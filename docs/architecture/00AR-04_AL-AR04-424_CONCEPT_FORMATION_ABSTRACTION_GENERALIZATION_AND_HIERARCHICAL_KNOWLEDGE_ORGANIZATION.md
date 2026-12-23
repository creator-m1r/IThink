# AL-AR04-424 — Concept Formation, Abstraction, Generalization & Hierarchical Knowledge Organization

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-423 · **Research dossier:** 123 · **Validation plan:** EXP-337 (84 authored scenarios)  
**Maturity:** L1 specification only. No runtime concept-learning engine, canonical SQL schema, feature registry or empirical validation is asserted.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-424 specifies how IThink discovers, forms, represents, tests, refines and governs concepts and abstractions. It converts evidence about particular instances into candidate shared structures, classifications, hierarchies, analogies and scoped generalization rules.

A concept is not merely a label or cluster. It is a versioned semantic object whose meaning may involve instances, features, definitions, mechanisms, relations, context, task and boundaries. A concept may have several complementary representations. Its applicability is never assumed to be universal.

## 2. Architectural ownership

- **AL-414:** semantic interpretation and contextual meaning.
- **AL-415:** logical, causal and counterfactual reasoning.
- **AL-418:** episodic records and temporal experience.
- **AL-421:** metacognitive quality assessment and uncertainty.
- **AL-422:** source-to-skill learning and governed skill acquisition.
- **AL-423:** typed world-model assertions, entities, relations, events and temporal/spatial structure.
- **AL-424:** concept formation, feature abstraction, category structure, concept hierarchies, analogies and generalization candidates.
- **AL-413:** durable knowledge and policy governance.
- **AL-386:** operational risk and authority.

AL-424 consumes typed instances and assertions from AL-423; it does not redefine their source truth. It proposes concept candidates and membership interpretations. AL-415 supplies specialist causal analysis; AL-424 must not infer causal identity from superficial resemblance. AL-413 governs durable concept and rule promotion.

## 3. What is a concept?

A concept is a versioned, task- and context-aware semantic organization that supports recognition, explanation, inference and communication. A concept may include:

1. identity and preferred labels;
2. definitions and alternative definitions;
3. positive, negative, ambiguous and boundary instances;
4. features and feature relations;
5. exemplars and prototype summaries;
6. necessary/sufficient conditions where defensible;
7. functional roles and mechanisms;
8. hierarchical and associative relations;
9. contexts and tasks in which it is activated;
10. exceptions, disanalogies and counterexamples;
11. uncertainty, evidence and provenance;
12. revision history and dependent knowledge.

The architecture does not assume all concepts have crisp necessary-and-sufficient definitions. Some are graded, family-resemblance, context-sensitive, theory-based or hybrid. The selected representation must be justified by the task and evidence.

## 4. Distinct representation families

- **Exemplar representation:** actual instances and their contexts. Preserves variation and boundary evidence.
- **Prototype representation:** an explicit summary of typical feature structure or distributions. Must expose support and dispersion; it is not itself an actual instance.
- **Definition-based representation:** candidate necessary/sufficient conditions, alternatives and exceptions.
- **Theory/mechanism representation:** explanatory structure, causal roles and background assumptions.
- **Functional representation:** role, inputs, outputs, constraints and purpose.
- **Structural/compositional representation:** components, topology and part-whole organization.
- **Process/behavior representation:** transitions, temporal structure, preconditions and effects.
- **Hybrid representation:** a versioned combination whose components remain individually inspectable.

No single representation is assumed to fit every concept. A useful concept may have stable identifiers and shared definitions while its active features vary by task and context. This is consistent with research on flexible conceptual representations; context-sensitive activation should not erase stable semantic anchors.

## 5. Feature semantics and evidence

Features are typed, defined, sourced and scoped. They may describe observable properties, relations, function, structure, mechanism, behavior, temporal pattern, context or constraints.

The system distinguishes:
- essential candidate feature;
- sufficient-condition candidate;
- typical feature;
- diagnostic feature;
- incidental feature;
- context-activated feature;
- unknown or unobserved feature;
- contradictory feature.

Frequency, salience or correlation alone does not establish necessity, sufficiency or essence. Feature selection must consider confounding, leakage, measurement reliability, missingness and task relevance. Original values remain linked to normalized values.

## 6. Abstraction

Abstraction identifies structure that remains useful across selected instances while suppressing distinctions irrelevant to a declared purpose. Every abstraction records:
- source instances and contexts;
- retained features and relations;
- discarded details;
- reason for each retained/discarded distinction;
- target task and intended scope;
- known failure cases;
- information-loss assessment.

Different tasks may require different abstractions of the same entities. A mechanical component may be abstracted by geometry for manufacturing, by function for system design, by material for thermal analysis, and by interfaces for assembly planning. These views are complementary, not competing claims about a single universal essence.

## 7. Generalization and its limits

Generalization creates a candidate claim about instances beyond those directly observed. Every candidate rule declares premises, target domain, scope, sample provenance, assumptions, support, exceptions, counterexample search and falsification conditions.

The system distinguishes:
- interpolation among familiar cases;
- extrapolation beyond observed feature ranges;
- transfer to a new population or domain;
- structural/causal transfer;
- analogy-based transfer;
- universal or law-like claim.

Evidence for one does not automatically support the others. A bounded search that finds no counterexample is not proof that none exists. An untested domain remains unverified, not implicitly covered.

## 8. Concept hierarchies and cross-cutting categories

Hierarchy relations require explicit semantics. Subclass, instance-of, part-of, material-of, functional specialization and temporal succession are not interchangeable. Direct parent links are stored separately from computed transitive reachability.

A concept may have multiple parents when different independent classification dimensions apply. Categories may overlap. The architecture therefore supports polyhierarchy and cross-cutting dimensions rather than forcing every concept into one exclusive tree.

Associative relations connect concepts without asserting broader/narrower meaning. Hierarchy cycles are invalid for strict broader/narrower relations; other cyclic semantic relations may be valid when explicitly typed.

## 9. Analogy

An analogy is a structured correspondence between entities, roles and relations across domains. It records mapped elements, preserved structure, confidence, evidence, disanalogies and transfer limits. Analogy can suggest a hypothesis; it does not prove that mechanisms or physical properties are identical.

## 10. Counterexamples and boundary testing

Concept formation must actively search for:
- false positives and false negatives;
- borderline instances;
- exceptions;
- counterexamples to candidate definitions;
- cases that resemble the prototype but fail the function;
- cases with different appearance but same functional role;
- domain-shifted and out-of-distribution examples;
- cases that expose hidden feature leakage or selection bias.

Counterexamples are durable evidence. They are not discarded merely because they reduce apparent model quality. Their effect may be to narrow scope, split a concept, add an exception, revise a feature, or reject the candidate.

## 11. Contextual flexibility and stable identity

A concept has a stable versioned identity and semantic lineage, but a task-specific view may activate different features and relations. The system records the context, task, audience, domain and time that produced the view. Contextual flexibility must not silently change the canonical definition or cause incompatible disciplinary meanings to be merged.

## 12. Algorithms AL424.01–AL424.36

### AL424.01 — Define concept-learning objective and context
Declare the target domain, intended decisions, context, granularity, evidence budget, excluded meanings and required generalization scope.

### AL424.02 — Collect candidate instances and non-instances
Assemble positive, negative, boundary, ambiguous and unlabeled examples while preserving source identity and selection process.

### AL424.03 — Extract candidate features
Derive observable, relational, functional, structural, causal, temporal and contextual features with provenance and extraction confidence.

### AL424.04 — Normalize feature semantics
Align units, scales, categorical vocabularies, coordinate frames and feature definitions without erasing original representations.

### AL424.05 — Separate essential, typical and incidental features
Evaluate candidate necessity, sufficiency, diagnosticity, causal relevance and context dependence; never infer essence from frequency alone.

### AL424.06 — Construct exemplar representations
Retain actual representative and boundary instances, their feature values, context and source lineage.

### AL424.07 — Construct prototype representations
Build explicit, revisable summaries of feature distributions or structured typical patterns with support, dispersion and applicability.

### AL424.08 — Construct definition-based concept candidates
Represent necessary conditions, sufficient conditions, jointly sufficient alternatives, constraints and exceptions as testable candidate definitions.

### AL424.09 — Construct theory-based concept candidates
Represent causal mechanisms, explanatory roles, functional organization and background assumptions that organize a concept.

### AL424.10 — Compare concept representation families
Compare exemplar, prototype, definitional, theory-based and hybrid representations; select by task and evidence rather than universal preference.

### AL424.11 — Discover candidate clusters and partitions
Identify recurring patterns and candidate groupings while recording distance functions, feature weights, missingness and sensitivity.

### AL424.12 — Discover discriminative features
Find features that separate candidate classes and evaluate false positives, false negatives, confounding and feature leakage.

### AL424.13 — Form candidate abstractions
Identify invariant structure across instances while recording discarded details, retained relations and abstraction purpose.

### AL424.14 — Form functional abstractions
Generalize by role, input-output behavior, constraints and purpose even when physical appearance differs.

### AL424.15 — Form structural and compositional abstractions
Identify component roles, topology, part-whole relations and permissible structural variation.

### AL424.16 — Form process and behavior abstractions
Extract common state transitions, temporal patterns, preconditions, effects and process variants.

### AL424.17 — Form causal and mechanistic abstractions
Generalize mechanisms only where causal assumptions and evidence support transfer; distinguish analogy from causal identity.

### AL424.18 — Construct concept hierarchies
Create broader/narrower relations with explicit relation semantics, direct parent edges, polyhierarchy and cycle checks.

### AL424.19 — Construct non-hierarchical concept relations
Represent associative, functional, causal, contrastive, sequential, partitive and analogical links without forcing them into taxonomy.

### AL424.20 — Discover superclasses and subclasses
Propose parent/child relations from feature, rule, function and instance evidence; retain competing placements.

### AL424.21 — Detect overlapping and cross-cutting categories
Represent multiple valid classification dimensions and overlapping membership without forcing a single tree.

### AL424.22 — Define context-dependent concept views
Instantiate a concept for a task or domain while preserving its stable identifier, shared core and context-specific feature activation.

### AL424.23 — Construct analogies and structural correspondences
Map roles and relations across domains, record correspondence strength and expose disanalogies and transfer limits.

### AL424.24 — Generate candidate generalization rules
Induce scoped rules from examples with explicit premises, domain, exceptions, support and falsification conditions.

### AL424.25 — Search for counterexamples and boundary cases
Actively seek examples that violate candidate definitions, feature assumptions, hierarchy edges or generalization rules.

### AL424.26 — Evaluate generalization to unseen instances
Test held-out and out-of-distribution examples, separating interpolation, extrapolation and cross-domain transfer.

### AL424.27 — Evaluate concept stability and drift
Track changes in feature distributions, meaning, context, usage and source populations over time.

### AL424.28 — Evaluate abstraction loss and information preservation
Record which distinctions are discarded and test whether the abstraction preserves information needed for declared tasks.

### AL424.29 — Refine concepts using feedback and errors
Update candidate versions from corrections, counterexamples and task outcomes without overwriting prior concept states.

### AL424.30 — Merge, split and version concepts
Merge only when semantic identity and scope justify it; split concepts when internal heterogeneity or incompatible contexts require distinct meanings.

### AL424.31 — Resolve conflicting concept definitions
Preserve competing definitions, identify disciplinary/context boundaries and require evidence or governance for canonical selection.

### AL424.32 — Align concept schemes across domains
Map concepts using exact, close, broader, narrower, related or uncertain relations and retain source vocabulary identifiers.

### AL424.33 — Generate explanations of category membership
Explain membership or non-membership through activated features, rules, exemplars, context, uncertainty and counterexamples.

### AL424.34 — Select concept granularity for a task
Choose an abstraction level that fits task requirements and disclose information lost or unresolved at that level.

### AL424.35 — Promote governed concept revisions
Submit candidate concept versions, evidence, validation, counterexamples and impact analysis to AL-413 for durable approval.

### AL424.36 — Replay concept formation and generalization
Reconstruct candidate generation, feature selection, abstraction, hierarchy changes, evaluations and revisions from source and algorithm versions.

## 13. Invariants INV424-01–INV424-55

1. **INV424-01:** Every concept-learning process declares target task, domain, context and intended generalization scope.
2. **INV424-02:** Every candidate instance retains source identity and selection provenance.
3. **INV424-03:** Positive, negative, ambiguous and unlabeled examples remain distinct.
4. **INV424-04:** Missing feature values are not silently treated as negative features.
5. **INV424-05:** Feature extraction preserves source spans or observation references.
6. **INV424-06:** Feature normalization retains original values and conversion lineage.
7. **INV424-07:** Frequency does not establish necessity, sufficiency or essence.
8. **INV424-08:** Typicality does not establish class membership by itself.
9. **INV424-09:** Incidental features are not promoted to defining features without evidence.
10. **INV424-10:** Exemplar records remain traceable to actual instances.
11. **INV424-11:** Prototype summaries disclose aggregation method, dispersion and support.
12. **INV424-12:** Definition-based concepts expose necessary/sufficient conditions and exceptions.
13. **INV424-13:** Theory-based concepts expose mechanisms and background assumptions.
14. **INV424-14:** No representation family is assumed universally superior for all tasks.
15. **INV424-15:** Cluster membership depends on an explicit feature space and distance/compatibility rule.
16. **INV424-16:** Feature weights and salience are context- and task-scoped.
17. **INV424-17:** Discriminative features are checked for leakage and confounding.
18. **INV424-18:** Abstraction records retained structure and discarded distinctions.
19. **INV424-19:** Functional similarity is not equated with physical identity.
20. **INV424-20:** Structural similarity is not equated with functional equivalence.
21. **INV424-21:** Process generalizations preserve relevant temporal and transition constraints.
22. **INV424-22:** Causal generalization requires causal evidence and explicit assumptions.
23. **INV424-23:** Hierarchy edges declare whether they are subclass, instance, partitive or another relation.
24. **INV424-24:** Direct broader/narrower edges are distinguished from transitive reachability.
25. **INV424-25:** Concept hierarchy cycles are rejected or explicitly represented as non-hierarchical relations.
26. **INV424-26:** Polyhierarchy is permitted when multiple independent classification dimensions apply.
27. **INV424-27:** Associative relations are not misrepresented as broader/narrower relations.
28. **INV424-28:** Overlapping categories are allowed when category criteria are not mutually exclusive.
29. **INV424-29:** Context-specific concept views preserve links to shared concept identity and source definition.
30. **INV424-30:** Analogical transfer records role correspondences and disanalogies.
31. **INV424-31:** Candidate generalization rules declare scope, support and falsification conditions.
32. **INV424-32:** Counterexamples are retained and cannot be silently discarded as noise.
33. **INV424-33:** Failure on boundary cases is reported separately from ordinary test failure.
34. **INV424-34:** Unseen-instance evaluation separates in-domain and out-of-domain generalization.
35. **INV424-35:** Interpolation performance is not claimed as extrapolation evidence.
36. **INV424-36:** Concept stability is monitored across time and changing populations.
37. **INV424-37:** Abstraction loss is assessed relative to declared task requirements.
38. **INV424-38:** Concept refinement creates immutable versions and preserves prior definitions.
39. **INV424-39:** Merge and split operations preserve lineage and membership history.
40. **INV424-40:** Conflicting definitions remain available until scope or evidence resolves them.
41. **INV424-41:** Cross-domain mappings preserve original concept identifiers and mapping type.
42. **INV424-42:** Membership explanations disclose decisive features and uncertainty.
43. **INV424-43:** Granularity selection records the task and information omitted.
44. **INV424-44:** Concept confidence is decomposed; a single scalar cannot replace evidence and scope.
45. **INV424-45:** Small or biased samples cannot justify universal category claims.
46. **INV424-46:** Generated evaluation examples are not assumed independent of concept-generation data.
47. **INV424-47:** Model disagreement is not resolved by unqualified majority vote.
48. **INV424-48:** Concept updates propagate to dependent classifications and rules for review.
49. **INV424-49:** Durable concept promotion requires AL-413 governance.
50. **INV424-50:** AL-424 cannot silently modify its own feature semantics or promotion policy.
51. **INV424-51:** Concept projections are read-only and preserve canonical lineage.
52. **INV424-52:** Resource-limited search is reported as incomplete, not as proof no counterexample exists.
53. **INV424-53:** All category and generalization decisions can be replayed from source and rule versions.
54. **INV424-54:** Conceptual hierarchy is not automatically equivalent to physical part-whole structure.
55. **INV424-55:** Every generalization states known exceptions, limitations and tested transfer domains.

## 14. Transient read-only projections

- **`ConceptCandidateProjection`** — Candidate concepts, target tasks, representation family, scope, status and provenance.
- **`FeatureEvidenceProjection`** — Feature definitions, values, normalization, support, salience, diagnosticity and source lineage.
- **`ExemplarPrototypeProjection`** — Actual exemplars, boundary cases, prototype summaries, dispersion and applicability.
- **`DefinitionMechanismProjection`** — Necessary/sufficient conditions, rules, causal mechanisms, assumptions and exceptions.
- **`AbstractionLossProjection`** — Retained invariants, discarded distinctions, intended task and assessed information loss.
- **`ConceptHierarchyProjection`** — Direct broader/narrower edges, relation semantics, polyhierarchy, cycles and cross-cutting categories.
- **`AnalogyMappingProjection`** — Cross-domain role correspondences, relation mappings, disanalogies and transfer limits.
- **`GeneralizationRuleProjection`** — Candidate rules, premises, support, scope, counterexamples and falsification criteria.
- **`EvaluationBoundaryProjection`** — Held-out examples, boundary tests, OOD transfer, stability, drift and robustness outcomes.
- **`ConceptGovernanceProjection`** — Version diffs, merge/split lineage, dependency impacts, approvals and rollback references.

## 15. Verdict vocabulary

- `PASS`
- `TASK_SCOPE_MISSING`
- `INSTANCE_PROVENANCE_MISSING`
- `LABEL_STATUS_COLLAPSED`
- `FEATURE_MISSINGNESS_HIDDEN`
- `FEATURE_PROVENANCE_MISSING`
- `NORMALIZATION_LINEAGE_MISSING`
- `ESSENCE_UNSUPPORTED`
- `TYPICALITY_OVERCLAIMED`
- `INCIDENTAL_FEATURE_PROMOTED`
- `EXEMPLAR_UNTRACEABLE`
- `PROTOTYPE_SUPPORT_MISSING`
- `DEFINITION_INCOMPLETE`
- `MECHANISM_ASSUMPTION_MISSING`
- `REPRESENTATION_UNJUSTIFIED`
- `FEATURE_SPACE_UNDECLARED`
- `FEATURE_LEAKAGE`
- `ABSTRACTION_LOSS_UNDISCLOSED`
- `FUNCTIONAL_IDENTITY_CONFLATED`
- `STRUCTURAL_FUNCTION_CONFLATED`
- `PROCESS_CONSTRAINT_LOST`
- `CAUSAL_TRANSFER_UNSUPPORTED`
- `HIERARCHY_SEMANTICS_MISSING`
- `HIERARCHY_CYCLE`
- `POLYHIERARCHY_REQUIRED`
- `ASSOCIATIVE_RELATION_MISCAST`
- `OVERLAP_FORCED_EXCLUSIVE`
- `CONTEXT_SCOPE_MISSING`
- `ANALOGY_DISANALOGY_MISSING`
- `GENERALIZATION_SCOPE_MISSING`
- `COUNTEREXAMPLE_SEARCH_INCOMPLETE`
- `BOUNDARY_FAILURE`
- `OOD_TRANSFER_UNVERIFIED`
- `DRIFT_DETECTED`
- `LOSS_ASSESSMENT_MISSING`
- `VERSION_HISTORY_BROKEN`
- `MERGE_SPLIT_LINEAGE_BROKEN`
- `DEFINITION_CONFLICT_UNRESOLVED`
- `MAPPING_TYPE_MISSING`
- `EXPLANATION_INCOMPLETE`
- `GRANULARITY_UNJUSTIFIED`
- `CONFIDENCE_UNCALIBRATED`
- `SAMPLE_BIAS`
- `EVALUATION_LEAKAGE`
- `DISAGREEMENT_UNRESOLVED`
- `DEPENDENCY_REVIEW_REQUIRED`
- `GOVERNANCE_REQUIRED`
- `PROMOTION_BLOCKED`
- `PROJECTION_MUTATION`
- `SEARCH_BUDGET_EXHAUSTED`
- `REPLAY_UNAVAILABLE`
- `PART_WHOLE_CONFLATED`
- `LIMITATIONS_UNDISCLOSED`
- `NOT_ASSESSABLE`
- `UNKNOWN`

## 16. Research dossier 123

See `docs/sources/123_CONCEPT_FORMATION_ABSTRACTION_GENERALIZATION_AND_HIERARCHICAL_KNOWLEDGE.md`.

## 17. Acceptance criteria

1. Concept candidates are scoped by task, domain and context.
2. Instances and features retain source lineage and missingness semantics.
3. Exemplar, prototype, definitional, theory-based and hybrid representations remain distinguishable.
4. Abstractions disclose retained structure and information loss.
5. Generalizations declare scope, support, exceptions and falsification conditions.
6. Counterexample and boundary search is an explicit lifecycle stage.
7. In-domain, extrapolative and cross-domain transfer are separately assessed.
8. Hierarchy relations have explicit semantics and support polyhierarchy.
9. Analogy records correspondences and disanalogies.
10. Contextual views preserve stable concept identity.
11. Concept changes create immutable versions and propagate dependency review.
12. Durable promotion remains governed by AL-413.

## 18. Status

Owner review NOT_STARTED. Runtime concept-learning engine NOT_IMPLEMENTED. Canonical SQL schema NOT_IMPLEMENTED. Feature registry NOT_IMPLEMENTED. Concept hierarchy service NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
