# AL-AR04-444 — Knowledge Integration, Cross-Domain Synthesis & Unified Knowledge Architecture

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-443 Belief Revision, Contradiction Resolution & Knowledge-State Coherence.  
**Related foundations:** AL-436 cognitive integration and meaning construction; AL-437 abstraction and generalization; AL-179 categorization; AL-180 structural analogy; AL-442 inference; AL-443 belief revision.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-444 specifies how one unified Cognitive Identity integrates knowledge originating in different disciplines, conceptual systems, source types, languages, modalities, models and levels of abstraction, while preserving the distinctions that make each item meaningful and scientifically/technically usable.

Its central capability is **controlled cross-domain knowledge integration**: discovering and validating correspondences, complementary relations, compatible constraints, shared structures, explanatory bridges and useful compositions between domain-specific knowledge without flattening those domains into one undifferentiated vocabulary or falsely equating concepts that merely look alike.

The intended result is not a second universal knowledge graph. It is a versioned, provenance-bearing integration episode and a set of typed mappings, synthesis proposals, dependency references, coverage assessments and validation obligations that are submitted to canonical owners. The canonical entities, propositions, sources, memories, categories, rules, causal models and World Model remain in their designated stores.

AL-444 must help the system answer:
- Which knowledge fragments concern the same real-world entity, process, mechanism, relation, constraint or question?
- Which fragments are equivalent, overlapping, broader/narrower, complementary, analogous, causally connected, contextually related or genuinely incompatible?
- Which apparent correspondences are only lexical, statistical, structural or functional similarities?
- What does each discipline mean by its terms, and under which assumptions, units, scales, methods and boundary conditions?
- Can knowledge from one field illuminate a problem in another, and what must be independently validated before transfer?
- Which source-domain facts are invariant, and which are domain-specific?
- Which gaps prevent a valid synthesis?
- Which alternative integrations remain possible?
- How does a synthesis change when one source, definition, rule, abstraction or belief is revised?
- How can a unified system reason across disciplines without erasing specialist precision?

## 2. Scope and non-goals

AL-444 owns the cross-domain integration workflow and its explicit integration artifacts:
- domain and conceptualization registration references;
- candidate correspondence generation and typed alignment;
- semantic and structural mismatch analysis;
- relation and constraint reconciliation;
- cross-domain bridge proposals;
- multi-source synthesis assembly;
- provenance and evidence lineage aggregation;
- coverage, completeness and integration-quality diagnostics;
- transfer-boundary and validation-obligation registration;
- dependency-aware invalidation and refresh requests;
- versioned integration episode, audit and owner handoff.

AL-444 does not own:
- canonical entity identity or source/document storage;
- semantic grounding of individual expressions or construction of task-local meaning;
- category learning or canonical taxonomy maintenance;
- abstraction learning, analogy mapping, causal-model construction or inference;
- belief revision and conflict adjudication;
- canonical World Model or long-term memory;
- empirical validation in a target scientific/engineering domain;
- strategic priority, attention, working memory, executive sequencing or action authorization.

It coordinates the owners that perform those capabilities. An integration artifact is not a new canonical fact merely because it is internally coherent.

## 3. Architectural ownership and boundaries

| Owner | Canonical responsibility | AL-444 interaction |
|---|---|---|
| AL-073 | one Cognitive Identity, shared runtime and shared state | all integration is work of the same mind, not a council of independent agents |
| AL-103 | language grounding, reference and linguistic interpretation | request grounded terms, senses, roles and ambiguity resolution |
| AL-113 / AL-423 | canonical cognitive state and World Model | read versioned canonical facts; submit reviewed integration proposals, never create a second World Model |
| AL-114 / AL-115 | perception and multimodal binding | consume modality-grounded observations and correspondence candidates |
| AL-116 | persistent entity identity | use canonical entity references; do not merge identities locally |
| AL-117 | associative relation discovery | consume associations as candidates, not as proof of equivalence or causality |
| AL-118 | retrieval | retrieve source and canonical records with scope/completeness metadata |
| AL-119 | chunking and memory packaging | request canonical packaging of validated reusable units |
| AL-120 | typed bindings, constraints and invariants | validate type, units, arity, roles, domains and constraints |
| AL-121 / AL-125 | skill composition and compositional synthesis | provide validated components and interface contracts |
| AL-127–129 | generalization/search, bounded search and algorithm verification | coordinate candidate search and verification obligations |
| AL-179 | categorization and relational learning | own category membership and canonical category structures; AL-444 proposes cross-domain category correspondences |
| AL-180 | structural analogy mapping | own analogy maps, systematic correspondences and disanalogies; AL-444 may request and consume them |
| AL-247–250 / AL-095 / AL-100 | internal models, causal models, experiments and transferability | own causal/experimental/transfer validity; AL-444 routes candidate bridges for assessment |
| AL-413 | durable knowledge governance | authorize canonical promotion, merge, retention and policy-compliant changes |
| AL-417 / AL-418 | real-world observation/action lifecycle and episodic memory | preserve observations, actions and episode history; integration cannot rewrite them |
| AL-420 | global workflow orchestration | coordinate task-level workflow dependencies; AL-444 owns cross-domain integration semantics |
| AL-421 | claim quality, evidence and calibration | consume claim/evidence assessments without inventing quality scores |
| AL-427 | value evaluation and strategic choice | supply task relevance and priority; usefulness never establishes truth |
| AL-429 | scientific discovery, hypothesis testing and evidence synthesis | adjudicate scientific evidence and empirical transfer claims |
| AL-434 | homeostasis and hardware resource budgets | provide compute/storage budgets; exhaustion yields partial integration |
| AL-435 | epistemic self-state, competence and metacognition | consume coverage, uncertainty and competence signals; no duplicate epistemic profile |
| AL-436 | task-scoped cognitive integration, meaning construction and coherent interpretation | delegate local meaning integration; AL-444 integrates across domains and conceptual systems |
| AL-437 | abstraction, hierarchy and generalized rule candidates | consume abstractions with declared scope and counterexamples; do not duplicate abstraction learner |
| AL-438 / AL-439 | curiosity/anomaly discovery and attention | send unresolved gaps or anomalies for exploration and allocate attention |
| AL-440 / AL-441 | working memory/context continuity and executive control | use shared active context; request sequencing without owning micro-control |
| AL-442 | typed inference, derivations, argumentation and proof certificates | request formal consequences and preserve derivation provenance |
| AL-443 | belief revision, contradiction diagnosis and knowledge-state coherence | submit conflict and dependency findings; AL-443 owns revision outcomes |
| AL-444 | cross-domain alignment, integration orchestration, synthesis artifacts and coverage | own typed bridges and integration episode, not canonical knowledge |

### Boundary rules

1. **Integration is not storage duplication.** Every imported item is a reference to its canonical owner and exact version, not a copied authoritative record.
2. **Integration is not meaning construction duplication.** AL-436 constructs task-relevant meaning from grounded material; AL-444 coordinates correspondence and synthesis across independently developed domain conceptualizations.
3. **Integration is not abstraction.** AL-437 owns construction and validation of abstractions and generalized rules. AL-444 can compose already scoped abstractions and request new ones.
4. **Integration is not analogy.** AL-180 owns structural analogy mapping. AL-444 cannot promote analogy into identity, equivalence or transfer validity.
5. **Integration is not categorization.** AL-179 owns category learning. A cross-domain mapping can propose category correspondence but cannot silently change membership.
6. **Integration is not inference.** AL-442 owns formal derivation. AL-444 records synthesis structure and delegates inferential consequences.
7. **Integration is not conflict resolution.** AL-443 owns belief revision. AL-444 preserves conflict records and asks for revision only through its contract.
8. **Integration is not scientific validation.** AL-429 and domain-specific empirical owners validate hypotheses and evidence.
9. **Integration is not causal transfer.** Causal invariance and transportability remain with causal/experimental owners.
10. **Integration is not a universal ontology imposed on all disciplines.** Domain conceptualizations remain independently versioned and may be partially overlapping or incommensurable.
11. **Integration artifacts are proposals or derived views until authorized.** Canonical promotion remains under AL-413 and relevant data owners.
12. **No discipline is treated as globally authoritative.** Authority is claim-, method-, scope- and context-specific.
13. **A unified mind can preserve plural models.** Functional specialization and domain-specific representations do not create independent cognitive identities.
14. **No automatic scalar integration score can erase dimensions.** Semantic, structural, provenance, coverage, evidence and transfer assessments remain separately inspectable.

## 4. Operational definitions

- **Knowledge item:** canonical reference to a proposition, definition, observation, model, method, rule, constraint, event, dataset, procedure or other typed information object.
- **Domain:** a scoped field of inquiry/practice with characteristic concepts, methods, units, assumptions, validation practices and problem classes.
- **Discipline:** a historically and institutionally situated knowledge practice; it may contain several subdomains and competing schools.
- **Domain conceptualization:** explicit set of domain concepts, relations, constraints, definitions, units, assumptions and intended interpretations.
- **Integration episode:** versioned bounded process that assembles and evaluates cross-domain references and candidate correspondences for a declared question or task.
- **Integration scope:** domains, subdomains, task, entities, temporal interval, jurisdiction, modality, scale and permitted transformations included in an episode.
- **Correspondence:** typed relation between two knowledge items or conceptual structures.
- **Exact equivalence:** correspondence asserting that two expressions/representations denote the same concept under declared semantics and scope; it requires evidence and owner review.
- **Near equivalence:** strong overlap with known differences; never silently normalized to identity.
- **Subsumption:** one concept or class is broader/narrower than another under a declared relation and scope.
- **Overlap:** two concepts share some instances or properties but neither subsumes the other.
- **Relatedness:** a typed association without identity or entailment.
- **Complementarity:** distinct knowledge items contribute different, jointly useful information to a declared synthesis.
- **Analogy:** structural correspondence between source and target systems; owned and validated by AL-180.
- **Functional correspondence:** two components serve comparable roles under specified conditions; does not establish identical mechanism.
- **Mechanistic correspondence:** proposed shared or comparable causal organization; requires causal evidence and owner validation.
- **Lexical match:** similarity of labels or terms; insufficient by itself for semantic correspondence.
- **Structural match:** similarity of graph/relational organization; insufficient by itself for identity.
- **Concept drift:** change in a concept's definition, extension, operationalization or accepted use over time.
- **Semantic heterogeneity:** differences in meaning, granularity, scope, assumptions, modeling choices, or intended use across representations.
- **Conceptual mismatch:** a specific incompatibility between two conceptualizations, such as different boundaries, definitions, units, roles or axioms.
- **Bridge relation:** explicitly typed relation connecting concepts or models across domains, with source/target roles and validation status.
- **Integration hypothesis:** proposed correspondence, synthesis or cross-domain explanatory bridge not yet validated.
- **Synthesis:** a constructed, traceable composition of knowledge items that supports a declared question or task while preserving source distinctions.
- **Unified knowledge architecture:** coordinated set of domain conceptualizations, mappings, evidence links, models and canonical references under one Cognitive Identity; not a single flattened ontology.
- **Cross-domain transfer:** use of a concept, rule, method, mechanism, model or procedure in another domain under an explicit transfer argument and target validation.
- **Transfer boundary:** declared conditions under which a proposed transfer is expected to hold or fail.
- **Invariance:** property/relationship shown to remain stable across a declared transformation family and domain scope.
- **Domain-specific invariant:** stable only within a particular domain, scale, method, environment or population.
- **False equivalence:** mapping that incorrectly treats distinct meanings, mechanisms, entities or constraints as identical.
- **False separation:** failure to recognize genuinely equivalent concepts because labels or representations differ.
- **Granularity mismatch:** correspondence failure caused by concepts describing different levels of detail.
- **Scale mismatch:** concepts refer to different spatial, temporal, organizational or quantitative scales.
- **Unit mismatch:** quantities use different measurement units, reference frames or operational definitions.
- **Method mismatch:** data or claims were produced under materially different procedures or assumptions.
- **Perspective mismatch:** representations describe different observers, roles, system boundaries or stakeholder views.
- **Complementary evidence:** evidence that contributes distinct dimensions; it is not automatically independent corroboration.
- **Source dependence:** shared origin, dataset, measurement, author chain or copied content that makes apparently multiple sources non-independent.
- **Integration coverage:** measured inventory of required items, domains, relations, evidence and constraints addressed versus missing or inaccessible.
- **Integration completeness:** fulfillment of declared required dimensions; not a claim that the knowledge universe is complete.
- **Integration quality profile:** multidimensional report of semantic fit, structural fit, provenance, evidence, scope, coverage, contradiction status, transfer readiness and validation gaps.
- **Synthesis artifact:** immutable/versioned proposal containing references, mappings, operators, rationale, provenance, limitations and validation obligations.
- **Canonical promotion:** owner-authorized publication of a new fact, relation, model or schema into a canonical store.
- **Projection:** read-only task/domain view derived from canonical sources and approved mappings.
- **Mapping confidence:** calibrated estimate for a specific mapping task, model and evidence set; not truth probability or permission to merge.
- **Open-world assumption:** absence of a known relation is not treated as proof that the relation is false.
- **Closed-world assumption:** a declared context in which a complete dataset/schema permits absence to be treated as false for specified predicates; never assumed globally.
- **Incommensurability:** lack of a justified common measurement, vocabulary or translation for a particular comparison; not proof that no relationship can ever be found.
- **Integration debt:** unresolved mappings, missing provenance, unreviewed bridges, incompatible scopes, stale dependencies and pending owner decisions.
- **Reproducible synthesis:** ability to reconstruct a synthesis from exact source versions, mappings, policies, operators and tool versions.

## 5. Integration principles

### 5.1 Preserve domain-local meaning before cross-domain alignment

Each concept must first be interpreted within its originating domain: definition, intended referent, operationalization, assumptions, units, scale, methods, time period, and known exceptions. Cross-domain comparison begins only after the system has enough grounded information to know what is being compared. If a source does not supply enough context, the item remains underspecified.

### 5.2 Typed correspondence, not binary match/no-match

Every proposed relation must use an explicit correspondence type. Minimum relation set:
- EXACT_EQUIVALENCE;
- CONTEXTUAL_EQUIVALENCE;
- NEAR_EQUIVALENCE;
- BROADER_THAN / NARROWER_THAN;
- OVERLAPS_WITH;
- DISJOINT_FROM;
- RELATED_TO;
- COMPLEMENTARY_TO;
- FUNCTIONALLY_CORRESPONDS_TO;
- STRUCTURALLY_ANALOGOUS_TO;
- CAUSALLY_RELATED_TO (candidate only; causal owner validation required);
- TRANSLATES_TO (with translation conditions);
- REPRESENTS_AT_DIFFERENT_GRANULARITY;
- CONFLICTS_WITH;
- UNKNOWN / NOT_ASSESSABLE.

Relations are directional where semantics require it. A mapping may have more than one relation type under distinct scopes. The system must not force a one-to-one global alignment when a many-to-many mapping is correct.

### 5.3 Correspondence dimensions remain separate

Evaluate independently:
- referential identity;
- definition and intension;
- extension/membership;
- attributes and relations;
- function and role;
- mechanism and causal structure;
- operationalization and measurement;
- scale and boundary;
- temporal validity;
- assumptions and axioms;
- evidence and provenance;
- intended task/use.

A mapping can match on one dimension and diverge on another. Similarity scores may assist candidate retrieval but cannot decide the mapping alone.

### 5.4 Synthesis must preserve source lineage

Every statement in a synthesis points to source references, exact versions, extraction/interpretation activity, mapping IDs and transformation operators. Copied/repeated sources do not count as independent evidence. Missing provenance remains an explicit gap.

### 5.5 Contradiction is a first-class integration result

If domains disagree, AL-444 records the conflict and its scope. It distinguishes different definitions, scales, methods, populations, boundary conditions, values, evidence, theories and genuine logical contradictions. AL-443 owns belief revision; AL-429 owns scientific evidence adjudication. Integration must not silently average, vote, or pick a winner.

### 5.6 Cross-domain transfer is a hypothesis

Transfer must declare source domain, target domain, mapped structures, preserved invariants, changed assumptions, boundary conditions, failure modes, negative-transfer risks, and target validation plan. Source-domain success is not target-domain validation.

## 6. End-to-end integration lifecycle

1. **Task framing:** declare the question, intended use, required outputs, risk and success criteria.
2. **Domain selection:** identify relevant disciplines/subdisciplines and justify inclusion/exclusion.
3. **Retrieval:** obtain versioned canonical/source references with coverage and access limitations.
4. **Local grounding:** resolve terms, entities, roles, units, assumptions and methods inside each domain.
5. **Conceptualization snapshot:** capture domain schema/concept definitions and version.
6. **Candidate alignment:** discover possible correspondences using lexical, attribute, structural, definitional, functional and contextual signals.
7. **Mismatch diagnosis:** identify semantic, identity, granularity, scale, unit, time, perspective, method and axiomatic mismatches.
8. **Typed mapping:** classify candidate relation, direction, scope, evidence, uncertainty and alternatives.
9. **Owner review:** route category, analogy, causal, semantic, identity and scientific decisions to designated owners.
10. **Constraint reconciliation:** compare compatible constraints, preserve incompatible ones, and identify conditional reconciliation.
11. **Synthesis assembly:** compose only validated mappings and explicitly provisional hypotheses; retain provenance and transformation steps.
12. **Inference delegation:** ask AL-442 for derivations; keep derivation status and proof certificates.
13. **Conflict/revision handoff:** route conflicts and changed dependencies to AL-443.
14. **Transfer assessment:** request AL-180 and causal/experimental owners to evaluate analogy/mechanism transfer; AL-429/domain owners validate empirical claims.
15. **Coverage and completeness audit:** check missing domains, sources, definitions, evidence, assumptions, counterexamples and validation obligations.
16. **Publish projection/proposal:** produce a read-only task-specific synthesis or governed canonical promotion proposal.
17. **Monitor and refresh:** watch source, mapping, ontology, rule and model version changes; invalidate dependent projections.
18. **Close:** preserve integration certificate, open obligations, unresolved conflicts and reproducibility manifest.

## 7. Thirty-six algorithms

**AL444.01 — Open an integration episode.** Receive a task/question and create an immutable episode ID. Capture the Cognitive Identity, task contract, intended use, risk, output type, context, temporal scope, required detail, and owner permissions. Verify that the request is a cross-domain integration task rather than ordinary retrieval or single-domain meaning construction. Reject missing critical scope or open an explicitly underspecified episode.

**AL444.02 — Define integration boundaries.** Determine included/excluded domains, subdomains, jurisdictions, scales, populations, time periods, modalities and system boundaries. Record why each domain is relevant and what exclusions may bias the result. Preserve multiple possible boundary configurations when the question is underdetermined. Verify all comparisons refer to explicit boundaries.

**AL444.03 — Discover relevant domain conceptualizations.** Retrieve domain vocabularies, schemas, ontologies, definitions, methods, measurement conventions, accepted assumptions and competing schools from canonical owners. Record exact version, steward, status and known limitations. Do not infer a domain's full conceptualization from one document or glossary. Mark inaccessible or undocumented areas.

**AL444.04 — Retrieve versioned knowledge references.** Request source documents, canonical propositions, entities, events, models, procedures and evidence records from AL-118 and their owners. Capture immutable references, source snapshots, publication/observation dates, access status and retrieval coverage. Do not copy records into an AL-444 canonical store. Verify every item has an owner and resolvable version or is explicitly unresolved.

**AL444.05 — Ground domain-local terms and referents.** Ask AL-103/436 to resolve each term within its originating context, including polysemy, abbreviations, historical definitions, translations, semantic roles and intended referents. Preserve alternative senses and exact quoted definitions. Do not compare terms solely by spelling or embedding proximity. Verify semantic scope is sufficient for alignment.

**AL444.06 — Normalize representational form without changing meaning.** Convert units, notation, schema forms, language labels, relation serialization and temporal formats only through declared reversible transformations. Preserve original values and transformation metadata. Never normalize away uncertainty, sign, coordinate frame, quantifier, modality or boundary condition. Verify round-trip reconstruction where applicable.

**AL444.07 — Build a domain comparison inventory.** Extract comparable dimensions: entities, concepts, properties, relations, roles, constraints, functions, mechanisms, units, methods, scales, time and assumptions. Mark non-comparable dimensions explicitly. Preserve domain-local attributes that have no counterpart elsewhere. Verify the inventory does not assume shared schema.

**AL444.08 — Generate candidate correspondences.** Use lexical, definitional, referential, attribute, relation-structure, functional and contextual signals to propose matches. Record which signals generated each candidate and their dependence. Candidate generation is retrieval, not acceptance. Ensure low lexical similarity does not suppress plausible conceptual matches and high lexical similarity does not force identity.

**AL444.09 — Classify correspondence type.** Assign a typed relation such as exact/contextual/near equivalence, subsumption, overlap, disjointness, relatedness, complementarity, functional correspondence, analogy, translation, granularity relation, conflict or unknown. Preserve direction, scope, cardinality and alternatives. Verify type semantics and owner authority before acceptance.

**AL444.10 — Test referential identity separately from concept similarity.** Determine whether two records refer to the same real-world entity, distinct entities of one type, a class and an instance, a model and its referent, or different objects with similar names. Delegate persistent identity to AL-116. Never merge entities because descriptions or labels are similar. Verify identity evidence and unresolved ambiguity.

**AL444.11 — Detect semantic and definitional heterogeneity.** Compare definitions, necessary/sufficient conditions, operational meanings, role structures, axioms, negation, quantification, modality and context. Identify extension mismatch and definition drift. Preserve multiple legitimate definitions where disciplinary practices differ. Verify a mapping does not erase a material semantic distinction.

**AL444.12 — Diagnose granularity, scale and boundary mismatch.** Compare levels such as molecule/cell/organism, component/machine/factory, individual/population, micro/meso/macro, event/process/system, and temporal/spatial resolution. Define valid aggregation/disaggregation operators where available. Do not equate a component with its whole or infer scale invariance without evidence. Verify transformations preserve task-critical detail.

**AL444.13 — Reconcile units, metrics and operationalizations.** Compare physical dimensions, units, reference frames, calibration, measurement methods, sampling, normalization, denominators, thresholds and uncertainty. Use typed dimensional checks via AL-120 and domain methods. Keep non-equivalent operationalizations distinct even when they share a label. Verify every converted value retains original unit and conversion lineage.

**AL444.14 — Compare assumptions, axioms and model boundaries.** Extract explicit and implicit assumptions, idealizations, ceteris-paribus clauses, closed/open-world premises, initial/boundary conditions and applicability limits. Identify incompatible assumptions and conditions under which models can coexist. Do not assume one domain's axioms apply in another. Verify each synthesis claim names the assumptions it requires.

**AL444.15 — Analyze relation-structure correspondences.** Compare typed graph neighborhoods, role structures, direction, arity, constraints and relation composition. Distinguish shared topology from shared semantics. Delegate systematic analogical mapping and disanalogies to AL-180. Verify that a structural match is not promoted to entity identity, causal equivalence or entailment.

**AL444.16 — Analyze functional and mechanistic correspondences.** Compare input/output roles, operating conditions, control loops, component functions and candidate mechanisms. Distinguish functional equivalence from mechanism identity. Route causal claims and invariance to AL-095/100/247–250. Verify the evidence supports the specific correspondence dimension claimed.

**AL444.17 — Identify complementary knowledge.** Find fragments that cover different dimensions of the same problem, such as mechanism plus measurement, structure plus function, theory plus boundary conditions, or clinical observation plus biological pathway. Record how they complement each other and what each does not establish. Do not count complementarity as independent corroboration. Verify no unsupported inference bridges the gap.

**AL444.18 — Identify overlap, duplication and source dependence.** Detect duplicate claims, paraphrased content, copied datasets, shared primary sources, repeated measurements and derivative publications. Reuse canonical identity where appropriate but preserve every source path. Separate information redundancy from independent evidence. Verify that multiple copies are not counted as multiple independent confirmations.

**AL444.19 — Preserve incommensurable and unmapped concepts.** When no justified translation or common metric exists, retain domain-local representations and mark the comparison NOT_ASSESSABLE or INCOMMENSURABLE for the declared dimension. State what additional theory, data or measurement could enable comparison. Do not force a lossy universal vocabulary. Verify the inability to map is scoped, not declared universal.

**AL444.20 — Register cross-domain bridge hypotheses.** Construct candidate bridge records with source/target concepts, relation type, mapping evidence, assumptions, predicted consequences, disanalogies, scope, uncertainty and falsification conditions. Label them HYPOTHESIS until reviewed. Route analogy, causal and scientific claims to owners. Verify each bridge has a discriminating validation obligation.

**AL444.21 — Assemble a provenance-preserving synthesis graph.** Create an episode-local graph of references and integration artifacts: source nodes, canonical references, mappings, operators, synthesis claims, evidence links, conflicts and validation obligations. Every edge is typed and versioned. This graph is a derived integration artifact, not a duplicate canonical knowledge graph. Verify provenance closure for each synthesis claim.

**AL444.22 — Compose compatible constraints.** Collect type, dimensional, logical, temporal, spatial, operational and safety constraints from domain owners. Determine whether constraints are compatible, conditionally compatible, incomparable or conflicting. Preserve source-specific constraints and precedence policies. Never silently average or weaken a hard constraint. Verify all composition operators and constraint owners.

**AL444.23 — Detect cross-domain contradictions and incompatibilities.** Compare claims only after semantic, scope, temporal, unit and method alignment. Classify conflicts as direct logical, definitional, model, empirical, measurement, boundary, value/normative or policy conflict. Preserve witnesses and route belief-state revision to AL-443 and scientific adjudication to AL-429. Verify no conflict is resolved by majority vote alone.

**AL444.24 — Construct a task-specific synthesis.** Select validated correspondences and complementary components relevant to the task. State the synthesis question, input references, mapping versions, composition operators, assumptions, known gaps, unresolved conflicts and scope. Keep provisional bridges visibly separate from established components. Verify each conclusion is traceable to its contributing items.

**AL444.25 — Delegate formal consequences to the reasoning engine.** Submit typed premises, mapping axioms, assumptions and constraints to AL-442 for deduction, induction, abduction, argumentation or other authorized inference. Receive derivation certificates and limitations. Do not present an integration graph path as a proof unless AL-442 certifies the inference. Verify every derived conclusion references the exact synthesis version.

**AL444.26 — Assess cross-domain transfer boundaries.** For any transferred method, rule, abstraction, model or mechanism, specify source/target domains, preserved structure, altered conditions, invariants, expected failure modes, negative transfer, target data and required experiments. Delegate causal transferability to causal owners and scientific validation to AL-429/domain experts. Verify target-domain validation is not inferred from source-domain success.

**AL444.27 — Evaluate integration coverage and completeness.** Compare actual episode contents against required domains, concepts, sources, methods, perspectives, constraints, evidence types, counterexamples and validation obligations. Report coverage by dimension and missingness reason. A complete episode means only that declared requirements were addressed, not that the world or domain is fully known. Verify completeness claims are scope-bound.

**AL444.28 — Produce a multidimensional integration quality profile.** Report semantic alignment, structural alignment, referential confidence, provenance completeness, evidence quality references, constraint compatibility, scope fit, contradiction status, coverage, transfer readiness and reproducibility separately. Use calibrated measures only where a validated method exists. Never collapse dimensions into an unvalidated universal score. Verify profile freshness and calibration metadata.

**AL444.29 — Maintain alternative synthesis candidates.** When multiple alignments, definitions, boundary choices or compositions are admissible, retain distinct candidates with explicit differences and consequences. Do not select one solely because it is shorter, more fluent or more familiar. Request AL-427 only for task-value prioritization, not truth adjudication. Verify all material alternatives remain inspectable.

**AL444.30 — Publish a read-only domain/task projection.** Generate a projection that presents the synthesis with source links, scope, definitions, provenance, confidence dimensions, caveats, conflicts, and unresolved obligations. Apply access permissions and presentation filtering without deleting canonical evidence. Verify the projection identifies its exact source and mapping versions.

**AL444.31 — Submit canonical promotion proposals.** Package proposed new relations, cross-domain definitions, validated bridges or schema mappings for AL-413 and relevant canonical owners. Include provenance, evidence, alternatives, impact, permissions and rollback/revision path. No integration candidate becomes canonical by default. Verify authorization before any canonical write.

**AL444.32 — Track integration dependencies and invalidation.** Record which source versions, concepts, mappings, abstractions, rules, models and beliefs support each synthesis. When an upstream item changes, mark dependent artifacts UNCHANGED, REVALIDATE, INVALIDATED, SUSPENDED, RECOMPUTE or OWNER_REVIEW and coordinate with AL-443/owners. Verify no stale synthesis remains marked current.

**AL444.33 — Perform incremental integration refresh.** Reprocess only affected portions when a source or mapping changes, while preserving unaffected references and provenance. Compare incremental result against full rebuild on deterministic fixtures. If dependency completeness is uncertain, request broader rebuild or mark PARTIAL. Verify no hidden stale dependency survives.

**AL444.34 — Monitor domain evolution and mapping drift.** Track versioned definitions, terminology changes, revised measurement standards, new methods, retired categories and competing schools. Distinguish actual conceptual change from label changes, source correction and data drift. Reassess mappings under the correct temporal scope. Verify old mappings remain historically reconstructable.

**AL444.35 — Audit reproducibility, integration debt and governance.** Verify source-version resolvability, mapping evidence, transformation reversibility, owner decisions, permission checks, unresolved conflicts, coverage and open validation obligations. Aggregate integration debt as separate dimensions. Do not claim reproducibility if source versions or tools are unavailable. Preserve the audit trail.

**AL444.36 — Close, suspend or escalate the integration episode.** Close only when declared requirements are satisfied or explicitly waived by an authorized owner, all critical mappings have statuses, provenance is adequate for the intended use, and pending obligations are visible. Suspend incomplete/resource-limited episodes with checkpoints. Escalate semantic, identity, scientific, causal, safety or governance questions to their owners. Verify terminal status and remaining integration debt.

## 8. State and interface contracts

These are episode-local interface contracts, not a proposal for a new canonical knowledge database. Reuse canonical stores and existing owner APIs.

### 8.1 IntegrationEpisode
episode_id; cognitive_identity_ref; task_contract_ref; scope; domain_refs; included/excluded_domains; baseline_owner_versions; status; resource_budget_ref; created_at; parent_episode_refs.

### 8.2 DomainConceptualizationRef
conceptualization_ref; domain_ref; steward_ref; schema_or_ontology_ref; version; valid_time; epistemic_time; definitions_ref; methods_ref; units_ref; assumptions_ref; coverage; access_status.

### 8.3 KnowledgeItemRef
item_ref; canonical_owner_ref; canonical_id; exact_version; item_type; domain_ref; semantic_context_ref; source_lineage_ref; valid_time; epistemic_status; access_policy_ref.

### 8.4 CorrespondenceCandidate
candidate_id; source_item_refs; target_item_refs; proposed_relation_type; direction; scope; evidence_dimensions; signal_lineage; alternatives; disanalogies; uncertainty_profile; status; owner_review_refs.

### 8.5 MappingDecision
mapping_id; candidate_ref; accepted_relation_type; declared_scope; supporting_evidence_refs; counterevidence_refs; owner_decision_refs; policy_ref; version; effective_time; expiry_or_review_trigger.

### 8.6 CrossDomainBridge
bridge_id; source_domain_ref; target_domain_ref; source_structure_refs; target_structure_refs; bridge_type; preserved_relations; altered_relations; assumptions; boundary_conditions; disanalogies; falsification_conditions; validation_plan_ref; status.

### 8.7 SynthesisArtifact
synthesis_id; episode_ref; question_ref; component_refs; mapping_refs; composition_operators; derived_claim_refs; provenance_graph_ref; constraints_ref; conflicts_ref; gaps_ref; scope; version; status.

### 8.8 ProvenanceManifest
manifest_id; source_refs; source_versions; transformation_activity_refs; mapping_versions; inference_certificates; agent_or_owner_refs; timestamps; source_dependence_groups; reconstruction_status.

### 8.9 IntegrationQualityProfile
profile_id; synthesis_ref; semantic_fit; structural_fit; identity_status; provenance_coverage; evidence_quality_refs; scope_fit; constraint_compatibility; conflict_status; coverage; transfer_readiness; reproducibility; completeness_status.

### 8.10 IntegrationDependency
dependency_id; dependent_artifact_ref; upstream_ref; dependency_type; exact_version; invalidation_rule; owner_ref; current_status; last_checked_at.

### 8.11 IntegrationProjection
projection_id; synthesis_ref; source_version_manifest; mapping_manifest; access_policy_ref; presentation_profile; freshness_status; generated_at.

### 8.12 IntegrationCertificate
certificate_id; episode_ref; task_contract_ref; scope; baseline_versions; selected_mappings; rejected_or_unresolved_mappings; synthesis_ref; validation_obligations; owner_decisions; quality_profile; limitations; reproducibility_manifest; audit_ref.

### 8.13 IntegrationDebtRecord
debt_id; episode_or_domain_scope; unresolved_mapping_refs; missing_provenance; stale_dependencies; unreviewed_bridges; incompatible_scopes; pending_owner_decisions; missing_validation; severity_dimensions; owner; due_or_trigger_condition.

## 9. Acceptance criteria

- 36 sequential detailed algorithms AL444.01–AL444.36.
- Domain-local meaning and conceptualization are preserved before cross-domain comparison.
- Correspondence types distinguish identity/equivalence, subsumption, overlap, relatedness, complementarity, analogy, functional correspondence, causal hypotheses, translation, conflict and unknown.
- Semantic, structural, referential, functional, mechanistic, measurement and scope dimensions remain separately inspectable.
- No string-only or embedding-only merge decision.
- No duplicate canonical entity registry, knowledge graph, World Model, memory or source store.
- AL-436, AL-437, AL-179, AL-180, AL-442 and AL-443 owner boundaries are explicit and respected.
- Every synthesis claim has traceable source/version/mapping/operator lineage.
- Source dependence and copied evidence are not counted as independent corroboration.
- Contradictions, incommensurability, uncertainty and unmapped concepts can remain unresolved.
- Transfer hypotheses declare target validation and negative-transfer risks.
- Canonical promotion requires owner authorization.
- Dependency invalidation, incremental refresh and reproducibility are specified.
- 63 invariants, 10 read-only projections, 96 unique sequential scenarios in 8 groups of 12.
- Research dossier and indexes updated; structural read-back performed.
- No runtime, implementation, SQL, empirical validation or consciousness claim without evidence.

## 10. Maturity and limitations

Maturity scale: L0 conceptual; L1 specified; L2 structurally audited; L3 locally implemented; L4 independently reproduced; L5 operationally validated. This document proposes L1 only.

Ontology matching and knowledge-graph alignment research demonstrates that semantic heterogeneity, context omissions, differing schemas and source overlap make integration non-trivial. A mapping system can propose correspondences, but no universal similarity function establishes identity. Provenance standards such as W3C PROV-O provide useful vocabulary for entities, activities, agents and derivation chains; they do not decide whether a claim is true or whether two domain concepts are equivalent. RDF named graphs can preserve separated graph contexts, but graph naming alone does not supply a complete domain semantics or guarantee correct interpretation.

Cross-disciplinary synthesis is not merely merging ontologies. It includes institutional, methodological, epistemic and practical differences between disciplines. Some concepts may be genuinely incommensurable for a given task; others may become comparable only after a justified translation or measurement protocol. A synthesis can be coherent and still be false, incomplete or overfitted. A candidate bridge may inspire research but does not validate transfer. A complete declared task checklist does not establish complete knowledge of the world.

No integration architecture establishes consciousness, subjective experience or human-equivalent understanding.

## 11. Open research questions

1. How should domain conceptualizations be represented when disciplines have overlapping but non-identical concepts and methods?
2. Which correspondence types require formal semantics and which can remain evidence-backed proposals?
3. How can alignment methods combine lexical, definitional, relational, functional and contextual evidence without hidden weighting?
4. How should one represent partial, many-to-many and context-dependent mappings without forcing ontology merge?
5. How can provenance dependence be detected when sources share unrecorded datasets, authors or copied passages?
6. How should integration distinguish a useful analogy from a transferable mechanism?
7. How should a unified mind reason across domains that lack a common measurement scale?
8. How can integration debt and coverage be measured without hiding qualitatively different gaps?
9. How should mapping drift be handled when a discipline changes its operational definition or accepted terminology?
10. What minimum evidence is required before a cross-domain bridge can support a high-consequence engineering or medical decision?
