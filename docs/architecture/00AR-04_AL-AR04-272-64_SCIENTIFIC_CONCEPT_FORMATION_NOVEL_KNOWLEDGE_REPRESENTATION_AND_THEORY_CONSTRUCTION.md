# AL-AR04-272-64 — Scientific Concept Formation, Novel Knowledge Representation and Theory Construction

**Status:** SPECIFICATION  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED  
**Dependencies:** AL-272-29–33, AL-272-37–47, AL-272-49–50, AL-272-58–63  
**Authority boundary:** concept and theory candidate construction, formal analysis and isolated verification only. No autonomous canonical ontology mutation, external deployment, physical experiment or source-code self-modification.

## 1. Purpose

Specify how IThink transforms evidence-backed observations, relations, mechanisms and existing knowledge into candidate scientific concepts, precise definitions, classifications, regularities, mathematical laws and coherent theories.

This capability addresses a different problem from retrieving or summarizing existing knowledge. It must construct new formal representations while retaining the complete path from source evidence to abstraction, definition, derivation, prediction and review.

A candidate concept is not automatically a real entity. A formally consistent theory is not automatically empirically true. A useful abstraction may be context-dependent, approximate or provisional.

## 2. Research basis and scope

### 2.1 Scientific concept formation as a formalizable process

Aguilar and Aguirre (2025), *How are Scientific Concepts Birthed? Typing Rules of Concept Formation in Theoretical Physics Reasoning*, arXiv:2509.10740. The authors propose formalizing concept discovery through type theory and compositional cognitive typing rules, including distinction, property preservation and concept change. They reconstruct historical episodes in theoretical physics and computationally model one path as program synthesis. This motivates explicit typed concept-construction rules, but the paper is a research proposal/preprint and does not establish a universal theory of human or machine concept formation. https://arxiv.org/abs/2509.10740

### 2.2 Scientific knowledge grows through conceptual structure

Kedrick, Levitskaya and Funk (2024), *Conceptual structure and the growth of scientific knowledge*, Nature Human Behaviour 8, 1915–1923. The study analyzes 2,605,224 papers across five decades and builds semantic networks of concepts from co-occurring noun phrases. It provides large-scale evidence that concept relationships and conceptual structures can be studied empirically. Co-occurrence networks, however, do not by themselves establish logical, causal or definitional relations. https://doi.org/10.1038/s41562-024-01957-x

### 2.3 Formal Concept Analysis and incremental concept learning

Formal Concept Analysis represents a formal context through objects, attributes and an incidence relation; concepts can be organized by extent-intent inclusion into a concept lattice. This offers an explicit, inspectable method for concept hierarchies and implications. A 2025 incremental concept-reduction study proposes handling changing object sets and reports evaluation on 15 datasets. These methods are useful for structured attribute contexts, but their output depends on attribute selection, context completeness and the chosen formalization; they do not automatically discover scientifically meaningful semantics. https://doi.org/10.1016/j.ijar.2024.109359

### 2.4 Combining data, background theory and symbolic derivation

Cory-Wright et al. (2024), *Evolving scientific discovery by unifying data and background knowledge with AI Hilbert*, Nature Communications 15, 5922. The method combines experimental data with symbolic background axioms, formulates polynomial discovery as constrained optimization, and uses Positivstellensatz certificates to verify certain derived statements. The demonstrated scope is important: polynomially expressible axioms/laws and the specified formal framework. IThink must not generalize its guarantees to arbitrary scientific theories or noisy empirical claims. https://doi.org/10.1038/s41467-024-50074-w

### 2.5 Relations between features matter

Wetzel and Kurtz (2025), *Featural relations in concept learning and generalization*, Cognition 261, 106147. The work emphasizes that some concepts depend on relations among features rather than independent feature values. This supports modeling relational attributes and constraints, not only flat lists of properties. https://doi.org/10.1016/j.cognition.2025.106147

### 2.6 Research limitations

- Semantic co-occurrence is not proof of meaning, entailment or causation.
- A formal concept lattice depends on the selected objects, attributes and incidence relation.
- A type-correct expression can still be empirically false.
- Symbolic equation discovery can overfit, exploit measurement artifacts or produce non-identifiable formulas.
- A theorem proves consequences of assumptions, not the empirical truth of those assumptions.
- Analogical transfer proposes a candidate mapping; it does not prove domain equivalence.

## 3. Core distinctions

- **Term** ≠ concept ≠ label ≠ definition.
- **Instance** ≠ attribute ≠ relation ≠ class.
- **Formal concept** ≠ psychological concept ≠ scientific entity.
- **Necessary condition** ≠ sufficient condition.
- **Prototype/typicality** ≠ strict membership.
- **Similarity** ≠ identity.
- **Co-occurrence** ≠ semantic relation.
- **Taxonomic relation** ≠ causal relation.
- **Formal consistency** ≠ empirical adequacy.
- **Derivation** ≠ observation.
- **Mathematical law candidate** ≠ validated natural law.
- **Theory coherence** ≠ truth.
- **Generalization** ≠ unrestricted universality.
- **Concept change** ≠ simple renaming.
- **New representation** ≠ new discovery of a real-world entity.
- **Candidate theory** ≠ canonical knowledge.

## 4. Ownership and architectural boundaries

- AL-272-29–33 own knowledge-to-algorithm transformation, verification, counterexamples and generalization of algorithms.
- AL-272-37–47 own prediction, causal analysis, scientific method, models, model discovery and multiscale modeling.
- AL-272-49 owns information-theoretic acquisition.
- AL-272-50 owns memory architecture and governed consolidation.
- AL-272-58–59 own integration and evidence conflict arbitration.
- AL-272-63 owns research-question discovery, hypothesis generation, acquisition planning and research episode lifecycle.
- **AL-272-64 owns scientific concept candidate construction, formal definitions, concept hierarchies, relational abstractions, theory composition and concept/theory revision proposals.**

It must reuse canonical entity identity and provenance systems rather than create competing stores. It does not own general-purpose crawling, evidence ingestion, statistical computation engines or final human approval.

## 5. Formal representation

A concept candidate is represented as:

`C = (id, v, L, T, D, X, I, R, K, S, E, U, H)`

Where:
- `id, v`: stable identity and immutable version;
- `L`: labels, symbols and language variants;
- `T`: type and semantic category;
- `D`: definition alternatives;
- `X`: extent, instances or applicability set;
- `I`: intent, attributes and defining constraints;
- `R`: relations to other concepts and entities;
- `K`: context, theory and assumptions;
- `S`: scope and boundary conditions;
- `E`: evidence and derivation provenance;
- `U`: uncertainty, ambiguity and disputed status;
- `H`: history, lineage and review state.

A scientific theory candidate is represented as:

`Th = (C, Def, Ax, Law, Mod, Pred, Dom, Proof, Emp, Alt, Ver)`

Where concepts, definitions, axioms, laws, models, predictions, domain, formal derivations, empirical evidence, alternatives and verification state are explicit versioned objects.

## 6. Concept formation pipeline

1. Select an immutable evidence and knowledge snapshot.
2. Extract candidate entities, attributes, relations, processes and constraints.
3. Build a formal context with explicit missingness semantics.
4. Identify recurring structures and candidate abstractions.
5. Generate alternative concept boundaries and definitions.
6. Assign types under explicit domain/theory contexts.
7. Test necessary/sufficient conditions and counterexamples.
8. Construct concept hierarchies and relation schemas.
9. Compare definitions with existing concepts and terminology.
10. Compose candidate concepts into explanatory structures.
11. Derive candidate regularities, equations and constraints.
12. Integrate background axioms with explicit dependencies.
13. Check type correctness, dimensional consistency and formal satisfiability.
14. Derive predictions and compare with independent evidence.
15. Search counterexamples and alternative conceptualizations.
16. Revise or split concepts and preserve their history.
17. Assemble candidate theories and dependency graphs.
18. Produce a reproducible dossier and human review proposal.

## 7. Formal Concept Analysis contract

A formal context is:

`K = (G, M, I)`

- `G`: finite set of objects;
- `M`: finite set of attributes;
- `I ⊆ G × M`: incidence relation.

The derivation operators map object sets to shared attributes and attribute sets to matching objects. A formal concept is a pair `(A, B)` satisfying the closure conditions; the resulting concept lattice is ordered by extent inclusion (dually, intent reverse inclusion).

IThink must explicitly record:
- how objects were selected;
- how attributes were operationalized;
- whether an attribute is binary, multivalued, fuzzy, temporal or relational;
- whether absence means false, unknown, unobserved or not applicable;
- context version and source lineage;
- concept stability under added/removed objects and attributes;
- lattice truncation or approximation, if any;
- implications and counterexamples.

A lattice is a mathematical structure over the encoded context, not a guarantee that its nodes correspond to natural kinds.

## 8. Typed concept formation

Typing judgments have the form:

`Γ ⊢ term : Type`

The context `Γ` contains assumptions, units, theory commitments, definitions and domain constraints. Every derived judgment records the premises and rule used.

Supported candidate operations include:
- distinction: separate two meanings or classes previously conflated;
- property preservation: retain selected properties under a transformation;
- concept change: alter the type or definition while recording changed assumptions;
- composition: construct a new concept from typed functions and relations;
- abstraction: replace instances with a general structure;
- specialization: add constraints and narrow applicability;
- generalization: remove constraints only when supported;
- analogy: map structural roles and explicitly mark unmatched properties;
- assumption/conclusion reorganization: generate alternative formulations and verify each derivation.

A typing rule cannot silently change the empirical status of a premise. The system must retain the exact context in which the judgment is valid.

## 9. Definition quality contract

Every candidate definition records:
- definiendum and definition version;
- definition form (intensional, extensional, operational, relational, axiomatic, model-relative or prototype-based);
- genus/type and distinguishing conditions where applicable;
- primitive terms and dependencies;
- necessary and sufficient conditions, if claimed;
- operational measurements and units, if empirical;
- positive, negative and borderline examples;
- counterexamples and known edge cases;
- context, scale, temporal validity and domain;
- competing definitions and translation relations;
- circularity, ambiguity, redundancy and consistency checks;
- source and derivation lineage.

Do not force all scientific concepts into one definition style. A mathematical object, a measured quantity, a process, a theoretical construct and a graded natural category may require different semantics.

## 10. Relation and taxonomy semantics

Relations must be typed with domain/range, arity, directionality, temporal behavior, modality, provenance and validity conditions.

Examples of distinct relations:
- is-a / subclass-of;
- instance-of;
- part-of;
- has-property;
- measured-by;
- depends-on;
- causes / contributes-to;
- equivalent-under-context;
- approximates;
- derived-from;
- contradicts;
- generalizes / specializes;
- temporally-precedes;
- invariant-under-transformation.

Never infer transitivity, symmetry, reflexivity or inverse relations unless the relation's formal contract warrants it. Causal edges must not be inferred from taxonomic or co-occurrence edges.

Taxonomies may be polyhierarchical. Multiple inheritance is allowed only with consistency checks and explicit resolution of inherited constraints.

## 11. Theory construction

A theory candidate consists of:
- concept registry and definitions;
- assumptions and axioms;
- laws and constraints;
- mathematical or computational models;
- derivation graph;
- predictions and observables;
- domain and boundary conditions;
- formal proof certificates where available;
- empirical tests and uncertainty;
- alternative theories and unresolved contradictions;
- revision history and review state.

Theory construction must support multiple models and competing theories. Inconsistency should be localized to a minimal or diagnostically useful subset where possible; it must not be hidden by deleting contradictory evidence.

A formal proof establishes a theorem relative to premises and semantics. Empirical support requires independent observations and valid measurement. The system must report both separately.

## 12. Mathematical and symbolic discovery

Candidate equations and laws must include:
- variable and parameter definitions;
- dimensions and units;
- domain and boundary conditions;
- invariance/symmetry assumptions;
- data sources and measurement uncertainty;
- fitting objective and complexity penalty;
- identifiability and parameter uncertainty;
- training/selection versus independent validation data;
- residual and counterexample analysis;
- symbolic derivation or proof certificate;
- scope of the claimed law.

Use symbolic regression and constrained optimization as candidate generators, not truth oracles. Prefer parsimonious explanations only under declared complexity criteria and empirical adequacy tests. Preserve Pareto alternatives where fit and complexity trade off.

## 13. Concept evolution and historical semantics

Concepts evolve. Preserve:
- stable identity distinct from labels;
- immutable versions of definitions;
- predecessor/successor and split/merge relations;
- preserved and changed properties;
- shifts in measurement and operationalization;
- theory contexts and historical usage;
- translation mappings across languages and disciplines;
- deprecated meanings without erasing historical evidence.

Do not overwrite a prior concept definition merely because a newer definition is preferred. A new definition may narrow, broaden, split or reinterpret a concept; each operation must be explicit.

## 14. Uncertainty, ambiguity and disagreement

Represent separately:
- epistemic uncertainty about truth;
- aleatoric variability in measurements;
- semantic ambiguity and polysemy;
- vagueness and borderline membership;
- incomplete context;
- disputed definition;
- model uncertainty;
- disagreement between sources or disciplines;
- undecidable or currently unformalized claims.

A probability distribution over candidate meanings is not the same as a fuzzy membership function or logical disjunction. Do not convert one representation into another without a declared mapping and semantics.

## 15. Data contracts

### ConceptRecord
concept_id; version; labels[]; type_ref; definition_refs[]; extent_ref; intent_ref; relation_refs[]; context_ref; scope; evidence_refs[]; uncertainty_ref; lineage_refs[]; status.

### FormalContext
context_id; version; object_refs[]; attribute_schema[]; incidence_records[]; missingness_semantics; extraction_method; provenance_refs[]; closure_algorithm; completeness_status.

### DefinitionCandidate
definition_id; concept_ref; version; definition_form; text; formal_expression; primitive_refs[]; necessary_conditions[]; sufficient_conditions[]; operationalization_refs[]; positive_examples[]; negative_examples[]; borderline_examples[]; counterexamples[]; context_ref; review_state.

### TypedJudgment
judgment_id; term_ref; type_ref; context_ref; premises[]; rule_id; derivation_ref; validity_scope; checker_version; status.

### RelationSchema
relation_id; label; domain_types[]; range_types[]; arity; directionality; logical_properties[]; temporal_semantics; causal_status; context_ref; evidence_refs[].

### TheoryCandidate
theory_id; version; concept_refs[]; definition_refs[]; axiom_refs[]; law_refs[]; model_refs[]; prediction_refs[]; domain; boundary_conditions[]; proof_refs[]; empirical_evidence_refs[]; alternatives[]; uncertainty_ref; lineage_ref; review_state.

### ConceptChange
change_id; concept_ref; old_version; proposed_version; change_type; preserved_properties[]; changed_properties[]; removed_properties[]; new_assumptions[]; evidence_refs[]; counterexamples[]; impact_analysis; approval_state.

### TheoryDossier
dossier_id; theory_ref; source_snapshot_refs[]; formal_context_refs[]; derivation_graph_ref; model_environment_ref; proof_certificate_refs[]; empirical_data_refs[]; counterexample_refs[]; version_manifest; integrity_hash; import_quarantine_state.

## 16. Procedures and invariants

40 procedures and 400 invariants:

### AL272-64-01 — Evidence-to-concept candidate extraction
Extract recurring entities, attributes, relations, mechanisms and invariants from claim-level evidence without discarding source context.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I001.** All concept claims are scoped to a declared domain, context and version. (evidence-to-concept candidate extraction).
- **I002.** Every candidate concept preserves source-level provenance and evidence lineage. (evidence-to-concept candidate extraction).
- **I003.** Unknown, missing, false and unobserved attributes are never conflated. (evidence-to-concept candidate extraction).
- **I004.** Formal membership, graded typicality and probabilistic belief remain distinct. (evidence-to-concept candidate extraction).
- **I005.** Concept labels are not treated as concept identity or definition. (evidence-to-concept candidate extraction).
- **I006.** Every generalization records its supporting instances and counterexamples. (evidence-to-concept candidate extraction).
- **I007.** Type judgments are valid only under their explicit assumptions and context. (evidence-to-concept candidate extraction).
- **I008.** Empirical support is never inferred from formal consistency alone. (evidence-to-concept candidate extraction).
- **I009.** Concept and theory revisions preserve immutable prior versions and rationale. (evidence-to-concept candidate extraction).
- **I010.** Canonical knowledge changes require authorized human approval. (evidence-to-concept candidate extraction).

### AL272-64-02 — Formal context construction
Construct a formal context of objects, attributes and incidence relations, recording missing, unknown, false and unobserved values separately.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I011.** All concept claims are scoped to a declared domain, context and version. (formal context construction).
- **I012.** Every candidate concept preserves source-level provenance and evidence lineage. (formal context construction).
- **I013.** Unknown, missing, false and unobserved attributes are never conflated. (formal context construction).
- **I014.** Formal membership, graded typicality and probabilistic belief remain distinct. (formal context construction).
- **I015.** Concept labels are not treated as concept identity or definition. (formal context construction).
- **I016.** Every generalization records its supporting instances and counterexamples. (formal context construction).
- **I017.** Type judgments are valid only under their explicit assumptions and context. (formal context construction).
- **I018.** Empirical support is never inferred from formal consistency alone. (formal context construction).
- **I019.** Concept and theory revisions preserve immutable prior versions and rationale. (formal context construction).
- **I020.** Canonical knowledge changes require authorized human approval. (formal context construction).

### AL272-64-03 — Formal concept lattice generation
Generate extent-intent pairs and their generalization/specialization ordering from a validated formal context.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I021.** All concept claims are scoped to a declared domain, context and version. (formal concept lattice generation).
- **I022.** Every candidate concept preserves source-level provenance and evidence lineage. (formal concept lattice generation).
- **I023.** Unknown, missing, false and unobserved attributes are never conflated. (formal concept lattice generation).
- **I024.** Formal membership, graded typicality and probabilistic belief remain distinct. (formal concept lattice generation).
- **I025.** Concept labels are not treated as concept identity or definition. (formal concept lattice generation).
- **I026.** Every generalization records its supporting instances and counterexamples. (formal concept lattice generation).
- **I027.** Type judgments are valid only under their explicit assumptions and context. (formal concept lattice generation).
- **I028.** Empirical support is never inferred from formal consistency alone. (formal concept lattice generation).
- **I029.** Concept and theory revisions preserve immutable prior versions and rationale. (formal concept lattice generation).
- **I030.** Canonical knowledge changes require authorized human approval. (formal concept lattice generation).

### AL272-64-04 — Concept candidate clustering
Group candidate instances using declared structural, relational and contextual similarity criteria; preserve non-transitive similarity.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I031.** All concept claims are scoped to a declared domain, context and version. (concept candidate clustering).
- **I032.** Every candidate concept preserves source-level provenance and evidence lineage. (concept candidate clustering).
- **I033.** Unknown, missing, false and unobserved attributes are never conflated. (concept candidate clustering).
- **I034.** Formal membership, graded typicality and probabilistic belief remain distinct. (concept candidate clustering).
- **I035.** Concept labels are not treated as concept identity or definition. (concept candidate clustering).
- **I036.** Every generalization records its supporting instances and counterexamples. (concept candidate clustering).
- **I037.** Type judgments are valid only under their explicit assumptions and context. (concept candidate clustering).
- **I038.** Empirical support is never inferred from formal consistency alone. (concept candidate clustering).
- **I039.** Concept and theory revisions preserve immutable prior versions and rationale. (concept candidate clustering).
- **I040.** Canonical knowledge changes require authorized human approval. (concept candidate clustering).

### AL272-64-05 — Feature and relation abstraction
Identify shared properties and relational patterns across instances while distinguishing intrinsic, relational, temporal and contextual features.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I041.** All concept claims are scoped to a declared domain, context and version. (feature and relation abstraction).
- **I042.** Every candidate concept preserves source-level provenance and evidence lineage. (feature and relation abstraction).
- **I043.** Unknown, missing, false and unobserved attributes are never conflated. (feature and relation abstraction).
- **I044.** Formal membership, graded typicality and probabilistic belief remain distinct. (feature and relation abstraction).
- **I045.** Concept labels are not treated as concept identity or definition. (feature and relation abstraction).
- **I046.** Every generalization records its supporting instances and counterexamples. (feature and relation abstraction).
- **I047.** Type judgments are valid only under their explicit assumptions and context. (feature and relation abstraction).
- **I048.** Empirical support is never inferred from formal consistency alone. (feature and relation abstraction).
- **I049.** Concept and theory revisions preserve immutable prior versions and rationale. (feature and relation abstraction).
- **I050.** Canonical knowledge changes require authorized human approval. (feature and relation abstraction).

### AL272-64-06 — Necessary and sufficient condition analysis
Test candidate defining conditions for necessity, sufficiency, independence, redundancy and counterexamples within a declared scope.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I051.** All concept claims are scoped to a declared domain, context and version. (necessary and sufficient condition analysis).
- **I052.** Every candidate concept preserves source-level provenance and evidence lineage. (necessary and sufficient condition analysis).
- **I053.** Unknown, missing, false and unobserved attributes are never conflated. (necessary and sufficient condition analysis).
- **I054.** Formal membership, graded typicality and probabilistic belief remain distinct. (necessary and sufficient condition analysis).
- **I055.** Concept labels are not treated as concept identity or definition. (necessary and sufficient condition analysis).
- **I056.** Every generalization records its supporting instances and counterexamples. (necessary and sufficient condition analysis).
- **I057.** Type judgments are valid only under their explicit assumptions and context. (necessary and sufficient condition analysis).
- **I058.** Empirical support is never inferred from formal consistency alone. (necessary and sufficient condition analysis).
- **I059.** Concept and theory revisions preserve immutable prior versions and rationale. (necessary and sufficient condition analysis).
- **I060.** Canonical knowledge changes require authorized human approval. (necessary and sufficient condition analysis).

### AL272-64-07 — Prototype and graded membership representation
Represent typicality and graded membership without replacing exact class membership or logical entailment.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I061.** All concept claims are scoped to a declared domain, context and version. (prototype and graded membership representation).
- **I062.** Every candidate concept preserves source-level provenance and evidence lineage. (prototype and graded membership representation).
- **I063.** Unknown, missing, false and unobserved attributes are never conflated. (prototype and graded membership representation).
- **I064.** Formal membership, graded typicality and probabilistic belief remain distinct. (prototype and graded membership representation).
- **I065.** Concept labels are not treated as concept identity or definition. (prototype and graded membership representation).
- **I066.** Every generalization records its supporting instances and counterexamples. (prototype and graded membership representation).
- **I067.** Type judgments are valid only under their explicit assumptions and context. (prototype and graded membership representation).
- **I068.** Empirical support is never inferred from formal consistency alone. (prototype and graded membership representation).
- **I069.** Concept and theory revisions preserve immutable prior versions and rationale. (prototype and graded membership representation).
- **I070.** Canonical knowledge changes require authorized human approval. (prototype and graded membership representation).

### AL272-64-08 — Concept boundary discovery
Search for positive, negative, borderline and adversarial examples that locate the current concept boundary.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I071.** All concept claims are scoped to a declared domain, context and version. (concept boundary discovery).
- **I072.** Every candidate concept preserves source-level provenance and evidence lineage. (concept boundary discovery).
- **I073.** Unknown, missing, false and unobserved attributes are never conflated. (concept boundary discovery).
- **I074.** Formal membership, graded typicality and probabilistic belief remain distinct. (concept boundary discovery).
- **I075.** Concept labels are not treated as concept identity or definition. (concept boundary discovery).
- **I076.** Every generalization records its supporting instances and counterexamples. (concept boundary discovery).
- **I077.** Type judgments are valid only under their explicit assumptions and context. (concept boundary discovery).
- **I078.** Empirical support is never inferred from formal consistency alone. (concept boundary discovery).
- **I079.** Concept and theory revisions preserve immutable prior versions and rationale. (concept boundary discovery).
- **I080.** Canonical knowledge changes require authorized human approval. (concept boundary discovery).

### AL272-64-09 — Scientific term and symbol grounding
Bind labels, symbols and multilingual terms to a stable concept identity, definitions and contextual senses.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I081.** All concept claims are scoped to a declared domain, context and version. (scientific term and symbol grounding).
- **I082.** Every candidate concept preserves source-level provenance and evidence lineage. (scientific term and symbol grounding).
- **I083.** Unknown, missing, false and unobserved attributes are never conflated. (scientific term and symbol grounding).
- **I084.** Formal membership, graded typicality and probabilistic belief remain distinct. (scientific term and symbol grounding).
- **I085.** Concept labels are not treated as concept identity or definition. (scientific term and symbol grounding).
- **I086.** Every generalization records its supporting instances and counterexamples. (scientific term and symbol grounding).
- **I087.** Type judgments are valid only under their explicit assumptions and context. (scientific term and symbol grounding).
- **I088.** Empirical support is never inferred from formal consistency alone. (scientific term and symbol grounding).
- **I089.** Concept and theory revisions preserve immutable prior versions and rationale. (scientific term and symbol grounding).
- **I090.** Canonical knowledge changes require authorized human approval. (scientific term and symbol grounding).

### AL272-64-10 — Context-indexed concept typing
Assign concepts and expressions to explicit type systems and theory contexts; reject incompatible operations and unit/type errors.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I091.** All concept claims are scoped to a declared domain, context and version. (context-indexed concept typing).
- **I092.** Every candidate concept preserves source-level provenance and evidence lineage. (context-indexed concept typing).
- **I093.** Unknown, missing, false and unobserved attributes are never conflated. (context-indexed concept typing).
- **I094.** Formal membership, graded typicality and probabilistic belief remain distinct. (context-indexed concept typing).
- **I095.** Concept labels are not treated as concept identity or definition. (context-indexed concept typing).
- **I096.** Every generalization records its supporting instances and counterexamples. (context-indexed concept typing).
- **I097.** Type judgments are valid only under their explicit assumptions and context. (context-indexed concept typing).
- **I098.** Empirical support is never inferred from formal consistency alone. (context-indexed concept typing).
- **I099.** Concept and theory revisions preserve immutable prior versions and rationale. (context-indexed concept typing).
- **I100.** Canonical knowledge changes require authorized human approval. (context-indexed concept typing).

### AL272-64-11 — Compositional concept construction
Compose primitive concepts through typed relations, functions, constraints and algebraic operations with derivation traces.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I101.** All concept claims are scoped to a declared domain, context and version. (compositional concept construction).
- **I102.** Every candidate concept preserves source-level provenance and evidence lineage. (compositional concept construction).
- **I103.** Unknown, missing, false and unobserved attributes are never conflated. (compositional concept construction).
- **I104.** Formal membership, graded typicality and probabilistic belief remain distinct. (compositional concept construction).
- **I105.** Concept labels are not treated as concept identity or definition. (compositional concept construction).
- **I106.** Every generalization records its supporting instances and counterexamples. (compositional concept construction).
- **I107.** Type judgments are valid only under their explicit assumptions and context. (compositional concept construction).
- **I108.** Empirical support is never inferred from formal consistency alone. (compositional concept construction).
- **I109.** Concept and theory revisions preserve immutable prior versions and rationale. (compositional concept construction).
- **I110.** Canonical knowledge changes require authorized human approval. (compositional concept construction).

### AL272-64-12 — Concept distinction discovery
Split an overloaded concept when instances, properties, predictions or operational roles require distinct identities.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I111.** All concept claims are scoped to a declared domain, context and version. (concept distinction discovery).
- **I112.** Every candidate concept preserves source-level provenance and evidence lineage. (concept distinction discovery).
- **I113.** Unknown, missing, false and unobserved attributes are never conflated. (concept distinction discovery).
- **I114.** Formal membership, graded typicality and probabilistic belief remain distinct. (concept distinction discovery).
- **I115.** Concept labels are not treated as concept identity or definition. (concept distinction discovery).
- **I116.** Every generalization records its supporting instances and counterexamples. (concept distinction discovery).
- **I117.** Type judgments are valid only under their explicit assumptions and context. (concept distinction discovery).
- **I118.** Empirical support is never inferred from formal consistency alone. (concept distinction discovery).
- **I119.** Concept and theory revisions preserve immutable prior versions and rationale. (concept distinction discovery).
- **I120.** Canonical knowledge changes require authorized human approval. (concept distinction discovery).

### AL272-64-13 — Property preservation and concept transformation
Transform a concept while declaring which properties are preserved, weakened, generalized, specialized or discarded.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I121.** All concept claims are scoped to a declared domain, context and version. (property preservation and concept transformation).
- **I122.** Every candidate concept preserves source-level provenance and evidence lineage. (property preservation and concept transformation).
- **I123.** Unknown, missing, false and unobserved attributes are never conflated. (property preservation and concept transformation).
- **I124.** Formal membership, graded typicality and probabilistic belief remain distinct. (property preservation and concept transformation).
- **I125.** Concept labels are not treated as concept identity or definition. (property preservation and concept transformation).
- **I126.** Every generalization records its supporting instances and counterexamples. (property preservation and concept transformation).
- **I127.** Type judgments are valid only under their explicit assumptions and context. (property preservation and concept transformation).
- **I128.** Empirical support is never inferred from formal consistency alone. (property preservation and concept transformation).
- **I129.** Concept and theory revisions preserve immutable prior versions and rationale. (property preservation and concept transformation).
- **I130.** Canonical knowledge changes require authorized human approval. (property preservation and concept transformation).

### AL272-64-14 — Concept versioning and lineage
Create immutable concept versions with parent, successor, derivation, review and deprecation links.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I131.** All concept claims are scoped to a declared domain, context and version. (concept versioning and lineage).
- **I132.** Every candidate concept preserves source-level provenance and evidence lineage. (concept versioning and lineage).
- **I133.** Unknown, missing, false and unobserved attributes are never conflated. (concept versioning and lineage).
- **I134.** Formal membership, graded typicality and probabilistic belief remain distinct. (concept versioning and lineage).
- **I135.** Concept labels are not treated as concept identity or definition. (concept versioning and lineage).
- **I136.** Every generalization records its supporting instances and counterexamples. (concept versioning and lineage).
- **I137.** Type judgments are valid only under their explicit assumptions and context. (concept versioning and lineage).
- **I138.** Empirical support is never inferred from formal consistency alone. (concept versioning and lineage).
- **I139.** Concept and theory revisions preserve immutable prior versions and rationale. (concept versioning and lineage).
- **I140.** Canonical knowledge changes require authorized human approval. (concept versioning and lineage).

### AL272-64-15 — Definition synthesis
Generate candidate definitions in necessary/sufficient, operational, relational, axiomatic and model-relative forms.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I141.** All concept claims are scoped to a declared domain, context and version. (definition synthesis).
- **I142.** Every candidate concept preserves source-level provenance and evidence lineage. (definition synthesis).
- **I143.** Unknown, missing, false and unobserved attributes are never conflated. (definition synthesis).
- **I144.** Formal membership, graded typicality and probabilistic belief remain distinct. (definition synthesis).
- **I145.** Concept labels are not treated as concept identity or definition. (definition synthesis).
- **I146.** Every generalization records its supporting instances and counterexamples. (definition synthesis).
- **I147.** Type judgments are valid only under their explicit assumptions and context. (definition synthesis).
- **I148.** Empirical support is never inferred from formal consistency alone. (definition synthesis).
- **I149.** Concept and theory revisions preserve immutable prior versions and rationale. (definition synthesis).
- **I150.** Canonical knowledge changes require authorized human approval. (definition synthesis).

### AL272-64-16 — Definition consistency verification
Check definitions for circularity, contradiction, redundancy, vacuity, type mismatch and unsupported primitives.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I151.** All concept claims are scoped to a declared domain, context and version. (definition consistency verification).
- **I152.** Every candidate concept preserves source-level provenance and evidence lineage. (definition consistency verification).
- **I153.** Unknown, missing, false and unobserved attributes are never conflated. (definition consistency verification).
- **I154.** Formal membership, graded typicality and probabilistic belief remain distinct. (definition consistency verification).
- **I155.** Concept labels are not treated as concept identity or definition. (definition consistency verification).
- **I156.** Every generalization records its supporting instances and counterexamples. (definition consistency verification).
- **I157.** Type judgments are valid only under their explicit assumptions and context. (definition consistency verification).
- **I158.** Empirical support is never inferred from formal consistency alone. (definition consistency verification).
- **I159.** Concept and theory revisions preserve immutable prior versions and rationale. (definition consistency verification).
- **I160.** Canonical knowledge changes require authorized human approval. (definition consistency verification).

### AL272-64-17 — Operationalization and measurement binding
Map abstract attributes to measurement procedures, instruments, units, scales, uncertainty and observable indicators.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I161.** All concept claims are scoped to a declared domain, context and version. (operationalization and measurement binding).
- **I162.** Every candidate concept preserves source-level provenance and evidence lineage. (operationalization and measurement binding).
- **I163.** Unknown, missing, false and unobserved attributes are never conflated. (operationalization and measurement binding).
- **I164.** Formal membership, graded typicality and probabilistic belief remain distinct. (operationalization and measurement binding).
- **I165.** Concept labels are not treated as concept identity or definition. (operationalization and measurement binding).
- **I166.** Every generalization records its supporting instances and counterexamples. (operationalization and measurement binding).
- **I167.** Type judgments are valid only under their explicit assumptions and context. (operationalization and measurement binding).
- **I168.** Empirical support is never inferred from formal consistency alone. (operationalization and measurement binding).
- **I169.** Concept and theory revisions preserve immutable prior versions and rationale. (operationalization and measurement binding).
- **I170.** Canonical knowledge changes require authorized human approval. (operationalization and measurement binding).

### AL272-64-18 — Ontology alignment and identity resolution
Compare concepts across vocabularies and domains; distinguish exact equivalence, close match, broader/narrower relation and unresolved mapping.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I171.** All concept claims are scoped to a declared domain, context and version. (ontology alignment and identity resolution).
- **I172.** Every candidate concept preserves source-level provenance and evidence lineage. (ontology alignment and identity resolution).
- **I173.** Unknown, missing, false and unobserved attributes are never conflated. (ontology alignment and identity resolution).
- **I174.** Formal membership, graded typicality and probabilistic belief remain distinct. (ontology alignment and identity resolution).
- **I175.** Concept labels are not treated as concept identity or definition. (ontology alignment and identity resolution).
- **I176.** Every generalization records its supporting instances and counterexamples. (ontology alignment and identity resolution).
- **I177.** Type judgments are valid only under their explicit assumptions and context. (ontology alignment and identity resolution).
- **I178.** Empirical support is never inferred from formal consistency alone. (ontology alignment and identity resolution).
- **I179.** Concept and theory revisions preserve immutable prior versions and rationale. (ontology alignment and identity resolution).
- **I180.** Canonical knowledge changes require authorized human approval. (ontology alignment and identity resolution).

### AL272-64-19 — Cross-domain structural analogy mapping
Map relational structures across domains while preserving correspondences, non-correspondences and transfer assumptions.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I181.** All concept claims are scoped to a declared domain, context and version. (cross-domain structural analogy mapping).
- **I182.** Every candidate concept preserves source-level provenance and evidence lineage. (cross-domain structural analogy mapping).
- **I183.** Unknown, missing, false and unobserved attributes are never conflated. (cross-domain structural analogy mapping).
- **I184.** Formal membership, graded typicality and probabilistic belief remain distinct. (cross-domain structural analogy mapping).
- **I185.** Concept labels are not treated as concept identity or definition. (cross-domain structural analogy mapping).
- **I186.** Every generalization records its supporting instances and counterexamples. (cross-domain structural analogy mapping).
- **I187.** Type judgments are valid only under their explicit assumptions and context. (cross-domain structural analogy mapping).
- **I188.** Empirical support is never inferred from formal consistency alone. (cross-domain structural analogy mapping).
- **I189.** Concept and theory revisions preserve immutable prior versions and rationale. (cross-domain structural analogy mapping).
- **I190.** Canonical knowledge changes require authorized human approval. (cross-domain structural analogy mapping).

### AL272-64-20 — Concept hierarchy and taxonomy induction
Construct typed hierarchies with multiple inheritance where justified; detect cycles and invalid subclass claims.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I191.** All concept claims are scoped to a declared domain, context and version. (concept hierarchy and taxonomy induction).
- **I192.** Every candidate concept preserves source-level provenance and evidence lineage. (concept hierarchy and taxonomy induction).
- **I193.** Unknown, missing, false and unobserved attributes are never conflated. (concept hierarchy and taxonomy induction).
- **I194.** Formal membership, graded typicality and probabilistic belief remain distinct. (concept hierarchy and taxonomy induction).
- **I195.** Concept labels are not treated as concept identity or definition. (concept hierarchy and taxonomy induction).
- **I196.** Every generalization records its supporting instances and counterexamples. (concept hierarchy and taxonomy induction).
- **I197.** Type judgments are valid only under their explicit assumptions and context. (concept hierarchy and taxonomy induction).
- **I198.** Empirical support is never inferred from formal consistency alone. (concept hierarchy and taxonomy induction).
- **I199.** Concept and theory revisions preserve immutable prior versions and rationale. (concept hierarchy and taxonomy induction).
- **I200.** Canonical knowledge changes require authorized human approval. (concept hierarchy and taxonomy induction).

### AL272-64-21 — Concept lattice and partial-order validation
Verify reflexivity, antisymmetry and transitivity for declared partial orders; preserve incomparable concepts.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I201.** All concept claims are scoped to a declared domain, context and version. (concept lattice and partial-order validation).
- **I202.** Every candidate concept preserves source-level provenance and evidence lineage. (concept lattice and partial-order validation).
- **I203.** Unknown, missing, false and unobserved attributes are never conflated. (concept lattice and partial-order validation).
- **I204.** Formal membership, graded typicality and probabilistic belief remain distinct. (concept lattice and partial-order validation).
- **I205.** Concept labels are not treated as concept identity or definition. (concept lattice and partial-order validation).
- **I206.** Every generalization records its supporting instances and counterexamples. (concept lattice and partial-order validation).
- **I207.** Type judgments are valid only under their explicit assumptions and context. (concept lattice and partial-order validation).
- **I208.** Empirical support is never inferred from formal consistency alone. (concept lattice and partial-order validation).
- **I209.** Concept and theory revisions preserve immutable prior versions and rationale. (concept lattice and partial-order validation).
- **I210.** Canonical knowledge changes require authorized human approval. (concept lattice and partial-order validation).

### AL272-64-22 — Relational schema induction
Infer candidate relation signatures, arity, domain/range types, cardinality, symmetry, transitivity and temporal behavior.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I211.** All concept claims are scoped to a declared domain, context and version. (relational schema induction).
- **I212.** Every candidate concept preserves source-level provenance and evidence lineage. (relational schema induction).
- **I213.** Unknown, missing, false and unobserved attributes are never conflated. (relational schema induction).
- **I214.** Formal membership, graded typicality and probabilistic belief remain distinct. (relational schema induction).
- **I215.** Concept labels are not treated as concept identity or definition. (relational schema induction).
- **I216.** Every generalization records its supporting instances and counterexamples. (relational schema induction).
- **I217.** Type judgments are valid only under their explicit assumptions and context. (relational schema induction).
- **I218.** Empirical support is never inferred from formal consistency alone. (relational schema induction).
- **I219.** Concept and theory revisions preserve immutable prior versions and rationale. (relational schema induction).
- **I220.** Canonical knowledge changes require authorized human approval. (relational schema induction).

### AL272-64-23 — Constraint and invariant extraction
Identify candidate conservation laws, invariants, boundary conditions and constraints across observations and models.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I221.** All concept claims are scoped to a declared domain, context and version. (constraint and invariant extraction).
- **I222.** Every candidate concept preserves source-level provenance and evidence lineage. (constraint and invariant extraction).
- **I223.** Unknown, missing, false and unobserved attributes are never conflated. (constraint and invariant extraction).
- **I224.** Formal membership, graded typicality and probabilistic belief remain distinct. (constraint and invariant extraction).
- **I225.** Concept labels are not treated as concept identity or definition. (constraint and invariant extraction).
- **I226.** Every generalization records its supporting instances and counterexamples. (constraint and invariant extraction).
- **I227.** Type judgments are valid only under their explicit assumptions and context. (constraint and invariant extraction).
- **I228.** Empirical support is never inferred from formal consistency alone. (constraint and invariant extraction).
- **I229.** Concept and theory revisions preserve immutable prior versions and rationale. (constraint and invariant extraction).
- **I230.** Canonical knowledge changes require authorized human approval. (constraint and invariant extraction).

### AL272-64-24 — Scientific regularity induction
Generate candidate regularities from repeated observations, temporal sequences and cross-context comparisons with scope qualifiers.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I231.** All concept claims are scoped to a declared domain, context and version. (scientific regularity induction).
- **I232.** Every candidate concept preserves source-level provenance and evidence lineage. (scientific regularity induction).
- **I233.** Unknown, missing, false and unobserved attributes are never conflated. (scientific regularity induction).
- **I234.** Formal membership, graded typicality and probabilistic belief remain distinct. (scientific regularity induction).
- **I235.** Concept labels are not treated as concept identity or definition. (scientific regularity induction).
- **I236.** Every generalization records its supporting instances and counterexamples. (scientific regularity induction).
- **I237.** Type judgments are valid only under their explicit assumptions and context. (scientific regularity induction).
- **I238.** Empirical support is never inferred from formal consistency alone. (scientific regularity induction).
- **I239.** Concept and theory revisions preserve immutable prior versions and rationale. (scientific regularity induction).
- **I240.** Canonical knowledge changes require authorized human approval. (scientific regularity induction).

### AL272-64-25 — Law and equation structure discovery
Search symbolic expressions and equation structures constrained by dimensions, units, symmetries, axioms and evidence.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I241.** All concept claims are scoped to a declared domain, context and version. (law and equation structure discovery).
- **I242.** Every candidate concept preserves source-level provenance and evidence lineage. (law and equation structure discovery).
- **I243.** Unknown, missing, false and unobserved attributes are never conflated. (law and equation structure discovery).
- **I244.** Formal membership, graded typicality and probabilistic belief remain distinct. (law and equation structure discovery).
- **I245.** Concept labels are not treated as concept identity or definition. (law and equation structure discovery).
- **I246.** Every generalization records its supporting instances and counterexamples. (law and equation structure discovery).
- **I247.** Type judgments are valid only under their explicit assumptions and context. (law and equation structure discovery).
- **I248.** Empirical support is never inferred from formal consistency alone. (law and equation structure discovery).
- **I249.** Concept and theory revisions preserve immutable prior versions and rationale. (law and equation structure discovery).
- **I250.** Canonical knowledge changes require authorized human approval. (law and equation structure discovery).

### AL272-64-26 — Dimensional and unit consistency verification
Verify dimensional homogeneity, unit conversions, scale conventions and dimensionless groups before physical interpretation.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I251.** All concept claims are scoped to a declared domain, context and version. (dimensional and unit consistency verification).
- **I252.** Every candidate concept preserves source-level provenance and evidence lineage. (dimensional and unit consistency verification).
- **I253.** Unknown, missing, false and unobserved attributes are never conflated. (dimensional and unit consistency verification).
- **I254.** Formal membership, graded typicality and probabilistic belief remain distinct. (dimensional and unit consistency verification).
- **I255.** Concept labels are not treated as concept identity or definition. (dimensional and unit consistency verification).
- **I256.** Every generalization records its supporting instances and counterexamples. (dimensional and unit consistency verification).
- **I257.** Type judgments are valid only under their explicit assumptions and context. (dimensional and unit consistency verification).
- **I258.** Empirical support is never inferred from formal consistency alone. (dimensional and unit consistency verification).
- **I259.** Concept and theory revisions preserve immutable prior versions and rationale. (dimensional and unit consistency verification).
- **I260.** Canonical knowledge changes require authorized human approval. (dimensional and unit consistency verification).

### AL272-64-27 — Axiom and background-theory integration
Combine candidate laws with explicit background axioms while tracking dependencies, assumptions and consistency status.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I261.** All concept claims are scoped to a declared domain, context and version. (axiom and background-theory integration).
- **I262.** Every candidate concept preserves source-level provenance and evidence lineage. (axiom and background-theory integration).
- **I263.** Unknown, missing, false and unobserved attributes are never conflated. (axiom and background-theory integration).
- **I264.** Formal membership, graded typicality and probabilistic belief remain distinct. (axiom and background-theory integration).
- **I265.** Concept labels are not treated as concept identity or definition. (axiom and background-theory integration).
- **I266.** Every generalization records its supporting instances and counterexamples. (axiom and background-theory integration).
- **I267.** Type judgments are valid only under their explicit assumptions and context. (axiom and background-theory integration).
- **I268.** Empirical support is never inferred from formal consistency alone. (axiom and background-theory integration).
- **I269.** Concept and theory revisions preserve immutable prior versions and rationale. (axiom and background-theory integration).
- **I270.** Canonical knowledge changes require authorized human approval. (axiom and background-theory integration).

### AL272-64-28 — Formal derivation and proof certificate generation
Produce proof objects or checkable derivation traces for formal consequences; distinguish theorem proof from empirical adequacy.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I271.** All concept claims are scoped to a declared domain, context and version. (formal derivation and proof certificate generation).
- **I272.** Every candidate concept preserves source-level provenance and evidence lineage. (formal derivation and proof certificate generation).
- **I273.** Unknown, missing, false and unobserved attributes are never conflated. (formal derivation and proof certificate generation).
- **I274.** Formal membership, graded typicality and probabilistic belief remain distinct. (formal derivation and proof certificate generation).
- **I275.** Concept labels are not treated as concept identity or definition. (formal derivation and proof certificate generation).
- **I276.** Every generalization records its supporting instances and counterexamples. (formal derivation and proof certificate generation).
- **I277.** Type judgments are valid only under their explicit assumptions and context. (formal derivation and proof certificate generation).
- **I278.** Empirical support is never inferred from formal consistency alone. (formal derivation and proof certificate generation).
- **I279.** Concept and theory revisions preserve immutable prior versions and rationale. (formal derivation and proof certificate generation).
- **I280.** Canonical knowledge changes require authorized human approval. (formal derivation and proof certificate generation).

### AL272-64-29 — Model selection and complexity control
Compare explanatory adequacy, complexity, identifiability and robustness; expose Pareto alternatives rather than hide trade-offs.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I281.** All concept claims are scoped to a declared domain, context and version. (model selection and complexity control).
- **I282.** Every candidate concept preserves source-level provenance and evidence lineage. (model selection and complexity control).
- **I283.** Unknown, missing, false and unobserved attributes are never conflated. (model selection and complexity control).
- **I284.** Formal membership, graded typicality and probabilistic belief remain distinct. (model selection and complexity control).
- **I285.** Concept labels are not treated as concept identity or definition. (model selection and complexity control).
- **I286.** Every generalization records its supporting instances and counterexamples. (model selection and complexity control).
- **I287.** Type judgments are valid only under their explicit assumptions and context. (model selection and complexity control).
- **I288.** Empirical support is never inferred from formal consistency alone. (model selection and complexity control).
- **I289.** Concept and theory revisions preserve immutable prior versions and rationale. (model selection and complexity control).
- **I290.** Canonical knowledge changes require authorized human approval. (model selection and complexity control).

### AL272-64-30 — Theory construction and dependency graph
Assemble concepts, definitions, axioms, laws, models and predictions into a versioned theory graph with explicit dependency edges.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I291.** All concept claims are scoped to a declared domain, context and version. (theory construction and dependency graph).
- **I292.** Every candidate concept preserves source-level provenance and evidence lineage. (theory construction and dependency graph).
- **I293.** Unknown, missing, false and unobserved attributes are never conflated. (theory construction and dependency graph).
- **I294.** Formal membership, graded typicality and probabilistic belief remain distinct. (theory construction and dependency graph).
- **I295.** Concept labels are not treated as concept identity or definition. (theory construction and dependency graph).
- **I296.** Every generalization records its supporting instances and counterexamples. (theory construction and dependency graph).
- **I297.** Type judgments are valid only under their explicit assumptions and context. (theory construction and dependency graph).
- **I298.** Empirical support is never inferred from formal consistency alone. (theory construction and dependency graph).
- **I299.** Concept and theory revisions preserve immutable prior versions and rationale. (theory construction and dependency graph).
- **I300.** Canonical knowledge changes require authorized human approval. (theory construction and dependency graph).

### AL272-64-31 — Theory consistency and satisfiability checking
Check logical consistency and satisfiability under stated semantics; isolate inconsistent subsets without erasing contradictions.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I301.** All concept claims are scoped to a declared domain, context and version. (theory consistency and satisfiability checking).
- **I302.** Every candidate concept preserves source-level provenance and evidence lineage. (theory consistency and satisfiability checking).
- **I303.** Unknown, missing, false and unobserved attributes are never conflated. (theory consistency and satisfiability checking).
- **I304.** Formal membership, graded typicality and probabilistic belief remain distinct. (theory consistency and satisfiability checking).
- **I305.** Concept labels are not treated as concept identity or definition. (theory consistency and satisfiability checking).
- **I306.** Every generalization records its supporting instances and counterexamples. (theory consistency and satisfiability checking).
- **I307.** Type judgments are valid only under their explicit assumptions and context. (theory consistency and satisfiability checking).
- **I308.** Empirical support is never inferred from formal consistency alone. (theory consistency and satisfiability checking).
- **I309.** Concept and theory revisions preserve immutable prior versions and rationale. (theory consistency and satisfiability checking).
- **I310.** Canonical knowledge changes require authorized human approval. (theory consistency and satisfiability checking).

### AL272-64-32 — Empirical adequacy and prediction validation
Evaluate theory-derived predictions against independent evidence, measurement uncertainty and declared applicability domains.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I311.** All concept claims are scoped to a declared domain, context and version. (empirical adequacy and prediction validation).
- **I312.** Every candidate concept preserves source-level provenance and evidence lineage. (empirical adequacy and prediction validation).
- **I313.** Unknown, missing, false and unobserved attributes are never conflated. (empirical adequacy and prediction validation).
- **I314.** Formal membership, graded typicality and probabilistic belief remain distinct. (empirical adequacy and prediction validation).
- **I315.** Concept labels are not treated as concept identity or definition. (empirical adequacy and prediction validation).
- **I316.** Every generalization records its supporting instances and counterexamples. (empirical adequacy and prediction validation).
- **I317.** Type judgments are valid only under their explicit assumptions and context. (empirical adequacy and prediction validation).
- **I318.** Empirical support is never inferred from formal consistency alone. (empirical adequacy and prediction validation).
- **I319.** Concept and theory revisions preserve immutable prior versions and rationale. (empirical adequacy and prediction validation).
- **I320.** Canonical knowledge changes require authorized human approval. (empirical adequacy and prediction validation).

### AL272-64-33 — Counterexample-driven concept and theory revision
Use counterexamples to revise definitions, split concepts, narrow scope or reject a theory while preserving prior versions.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I321.** All concept claims are scoped to a declared domain, context and version. (counterexample-driven concept and theory revision).
- **I322.** Every candidate concept preserves source-level provenance and evidence lineage. (counterexample-driven concept and theory revision).
- **I323.** Unknown, missing, false and unobserved attributes are never conflated. (counterexample-driven concept and theory revision).
- **I324.** Formal membership, graded typicality and probabilistic belief remain distinct. (counterexample-driven concept and theory revision).
- **I325.** Concept labels are not treated as concept identity or definition. (counterexample-driven concept and theory revision).
- **I326.** Every generalization records its supporting instances and counterexamples. (counterexample-driven concept and theory revision).
- **I327.** Type judgments are valid only under their explicit assumptions and context. (counterexample-driven concept and theory revision).
- **I328.** Empirical support is never inferred from formal consistency alone. (counterexample-driven concept and theory revision).
- **I329.** Concept and theory revisions preserve immutable prior versions and rationale. (counterexample-driven concept and theory revision).
- **I330.** Canonical knowledge changes require authorized human approval. (counterexample-driven concept and theory revision).

### AL272-64-34 — Concept transfer and generalization testing
Test whether definitions, properties and laws transfer across populations, scales, regimes and domains without unsupported extrapolation.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I331.** All concept claims are scoped to a declared domain, context and version. (concept transfer and generalization testing).
- **I332.** Every candidate concept preserves source-level provenance and evidence lineage. (concept transfer and generalization testing).
- **I333.** Unknown, missing, false and unobserved attributes are never conflated. (concept transfer and generalization testing).
- **I334.** Formal membership, graded typicality and probabilistic belief remain distinct. (concept transfer and generalization testing).
- **I335.** Concept labels are not treated as concept identity or definition. (concept transfer and generalization testing).
- **I336.** Every generalization records its supporting instances and counterexamples. (concept transfer and generalization testing).
- **I337.** Type judgments are valid only under their explicit assumptions and context. (concept transfer and generalization testing).
- **I338.** Empirical support is never inferred from formal consistency alone. (concept transfer and generalization testing).
- **I339.** Concept and theory revisions preserve immutable prior versions and rationale. (concept transfer and generalization testing).
- **I340.** Canonical knowledge changes require authorized human approval. (concept transfer and generalization testing).

### AL272-64-35 — Conceptual change and paradigm comparison
Compare successive concept systems by preserved meaning, changed assumptions, translated terms, incommensurability and empirical consequences.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I341.** All concept claims are scoped to a declared domain, context and version. (conceptual change and paradigm comparison).
- **I342.** Every candidate concept preserves source-level provenance and evidence lineage. (conceptual change and paradigm comparison).
- **I343.** Unknown, missing, false and unobserved attributes are never conflated. (conceptual change and paradigm comparison).
- **I344.** Formal membership, graded typicality and probabilistic belief remain distinct. (conceptual change and paradigm comparison).
- **I345.** Concept labels are not treated as concept identity or definition. (conceptual change and paradigm comparison).
- **I346.** Every generalization records its supporting instances and counterexamples. (conceptual change and paradigm comparison).
- **I347.** Type judgments are valid only under their explicit assumptions and context. (conceptual change and paradigm comparison).
- **I348.** Empirical support is never inferred from formal consistency alone. (conceptual change and paradigm comparison).
- **I349.** Concept and theory revisions preserve immutable prior versions and rationale. (conceptual change and paradigm comparison).
- **I350.** Canonical knowledge changes require authorized human approval. (conceptual change and paradigm comparison).

### AL272-64-36 — Uncertainty, ambiguity and vagueness management
Represent uncertainty, polysemy, borderline membership, underspecification and disagreement as distinct semantic conditions.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I351.** All concept claims are scoped to a declared domain, context and version. (uncertainty, ambiguity and vagueness management).
- **I352.** Every candidate concept preserves source-level provenance and evidence lineage. (uncertainty, ambiguity and vagueness management).
- **I353.** Unknown, missing, false and unobserved attributes are never conflated. (uncertainty, ambiguity and vagueness management).
- **I354.** Formal membership, graded typicality and probabilistic belief remain distinct. (uncertainty, ambiguity and vagueness management).
- **I355.** Concept labels are not treated as concept identity or definition. (uncertainty, ambiguity and vagueness management).
- **I356.** Every generalization records its supporting instances and counterexamples. (uncertainty, ambiguity and vagueness management).
- **I357.** Type judgments are valid only under their explicit assumptions and context. (uncertainty, ambiguity and vagueness management).
- **I358.** Empirical support is never inferred from formal consistency alone. (uncertainty, ambiguity and vagueness management).
- **I359.** Concept and theory revisions preserve immutable prior versions and rationale. (uncertainty, ambiguity and vagueness management).
- **I360.** Canonical knowledge changes require authorized human approval. (uncertainty, ambiguity and vagueness management).

### AL272-64-37 — Human semantic adjudication and review
Route ambiguous, high-impact or ontology-changing proposals to authorized reviewers with evidence, alternatives and impact analysis.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I361.** All concept claims are scoped to a declared domain, context and version. (human semantic adjudication and review).
- **I362.** Every candidate concept preserves source-level provenance and evidence lineage. (human semantic adjudication and review).
- **I363.** Unknown, missing, false and unobserved attributes are never conflated. (human semantic adjudication and review).
- **I364.** Formal membership, graded typicality and probabilistic belief remain distinct. (human semantic adjudication and review).
- **I365.** Concept labels are not treated as concept identity or definition. (human semantic adjudication and review).
- **I366.** Every generalization records its supporting instances and counterexamples. (human semantic adjudication and review).
- **I367.** Type judgments are valid only under their explicit assumptions and context. (human semantic adjudication and review).
- **I368.** Empirical support is never inferred from formal consistency alone. (human semantic adjudication and review).
- **I369.** Concept and theory revisions preserve immutable prior versions and rationale. (human semantic adjudication and review).
- **I370.** Canonical knowledge changes require authorized human approval. (human semantic adjudication and review).

### AL272-64-38 — Concept and theory memory integration proposal
Prepare additive, versioned updates to knowledge stores without autonomous mutation of canonical concepts or theory records.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I371.** All concept claims are scoped to a declared domain, context and version. (concept and theory memory integration proposal).
- **I372.** Every candidate concept preserves source-level provenance and evidence lineage. (concept and theory memory integration proposal).
- **I373.** Unknown, missing, false and unobserved attributes are never conflated. (concept and theory memory integration proposal).
- **I374.** Formal membership, graded typicality and probabilistic belief remain distinct. (concept and theory memory integration proposal).
- **I375.** Concept labels are not treated as concept identity or definition. (concept and theory memory integration proposal).
- **I376.** Every generalization records its supporting instances and counterexamples. (concept and theory memory integration proposal).
- **I377.** Type judgments are valid only under their explicit assumptions and context. (concept and theory memory integration proposal).
- **I378.** Empirical support is never inferred from formal consistency alone. (concept and theory memory integration proposal).
- **I379.** Concept and theory revisions preserve immutable prior versions and rationale. (concept and theory memory integration proposal).
- **I380.** Canonical knowledge changes require authorized human approval. (concept and theory memory integration proposal).

### AL272-64-39 — Reproducible concept/theory dossier
Package source evidence, formal contexts, definitions, derivations, models, proofs, counterexamples, versions and dependencies for deterministic review.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I381.** All concept claims are scoped to a declared domain, context and version. (reproducible concept/theory dossier).
- **I382.** Every candidate concept preserves source-level provenance and evidence lineage. (reproducible concept/theory dossier).
- **I383.** Unknown, missing, false and unobserved attributes are never conflated. (reproducible concept/theory dossier).
- **I384.** Formal membership, graded typicality and probabilistic belief remain distinct. (reproducible concept/theory dossier).
- **I385.** Concept labels are not treated as concept identity or definition. (reproducible concept/theory dossier).
- **I386.** Every generalization records its supporting instances and counterexamples. (reproducible concept/theory dossier).
- **I387.** Type judgments are valid only under their explicit assumptions and context. (reproducible concept/theory dossier).
- **I388.** Empirical support is never inferred from formal consistency alone. (reproducible concept/theory dossier).
- **I389.** Concept and theory revisions preserve immutable prior versions and rationale. (reproducible concept/theory dossier).
- **I390.** Canonical knowledge changes require authorized human approval. (reproducible concept/theory dossier).

### AL272-64-40 — Cross-representation consistency and interoperability
Check agreement among natural-language definitions, typed expressions, ontology graphs, equations, tables and executable models.

**Inputs:** versioned knowledge snapshot; evidence/claim references; domain and theory context; typed ontology; candidate objects, attributes and relations; constraints; uncertainty and review policies. **Outputs:** candidate concept/definition/relation/theory artifact, formal derivation, provenance graph, counterexample set, applicability scope and review proposal. **Failure behavior:** preserve the failed derivation and diagnostics; mark unresolved or inconsistent; never silently coerce types, erase counterexamples or promote a candidate.

**Invariants**
- **I391.** All concept claims are scoped to a declared domain, context and version. (cross-representation consistency and interoperability).
- **I392.** Every candidate concept preserves source-level provenance and evidence lineage. (cross-representation consistency and interoperability).
- **I393.** Unknown, missing, false and unobserved attributes are never conflated. (cross-representation consistency and interoperability).
- **I394.** Formal membership, graded typicality and probabilistic belief remain distinct. (cross-representation consistency and interoperability).
- **I395.** Concept labels are not treated as concept identity or definition. (cross-representation consistency and interoperability).
- **I396.** Every generalization records its supporting instances and counterexamples. (cross-representation consistency and interoperability).
- **I397.** Type judgments are valid only under their explicit assumptions and context. (cross-representation consistency and interoperability).
- **I398.** Empirical support is never inferred from formal consistency alone. (cross-representation consistency and interoperability).
- **I399.** Concept and theory revisions preserve immutable prior versions and rationale. (cross-representation consistency and interoperability).
- **I400.** Canonical knowledge changes require authorized human approval. (cross-representation consistency and interoperability).

## 17. Required implementation modules

1. Concept candidate registry with immutable version history.
2. Claim-to-concept evidence mapper.
3. Formal-context builder with explicit missingness semantics.
4. Formal Concept Analysis and concept lattice engine.
5. Attribute, relation and feature abstraction engine.
6. Definition candidate generator and validator.
7. Type context and typing judgment checker.
8. Concept distinction/composition/transformation engine.
9. Ontology alignment and identity resolution.
10. Taxonomy and partial-order validator.
11. Relational schema induction engine.
12. Constraint and invariant extraction adapter.
13. Symbolic law discovery adapter.
14. Dimensional analysis and unit checker.
15. Axiom and background theory registry.
16. Formal proof/certificate verification adapter.
17. Theory composition and dependency graph.
18. Empirical prediction and validation adapter.
19. Counterexample-driven concept revision manager.
20. Human review, memory proposal and reproducible dossier exporter.

## 18. Acceptance criteria

- Candidate concepts retain claim-level provenance and source snapshot identity.
- Formal contexts preserve unknown, false, missing and not-applicable distinctions.
- FCA closure and lattice relations are independently checked on finite fixtures.
- Concept hierarchy edges obey declared relation semantics.
- Type judgments record complete context and premises.
- Definitions are tested for circularity, ambiguity, vacuity and counterexamples.
- Operational definitions link to measurements, units and calibration.
- Concept changes preserve prior versions and describe semantic impact.
- Cross-domain analogies retain structural mismatches and transfer limits.
- Equations pass dimensional checks and are tested on independent evidence.
- Proof certificates are checked independently where supported.
- Formal consistency and empirical adequacy are reported separately.
- Contradictions and alternative theories remain accessible.
- Canonical ontology/theory updates require human approval.
- Dossiers preserve dependencies and import into quarantine.
- No autonomous external action or source-code modification occurs.

## 19. Open implementation questions

1. Which existing SQL knowledge tables own canonical entity identity and relation provenance?
2. Which FCA algorithm and lattice representation are practical for the current CPU/memory budget?
3. How will multi-valued, fuzzy, temporal and relational attributes coexist without semantic collapse?
4. Which type-theory fragment is sufficiently expressive and independently checkable for the first implementation?
5. How will candidate labels be grounded when no established term exists?
6. How will semantic novelty be distinguished from rediscovery under alternate terminology?
7. How will domain experts review competing definitions and concept splits?
8. Which symbolic regression/proof backends can run locally without GPU dependencies?
9. How will theory comparison represent partial translation between incompatible conceptual frameworks?
10. What small public-data demonstrator can validate concept formation without claiming a new scientific law?

## 20. References

- Aguilar, O., & Aguirre, A. (2025). *How are Scientific Concepts Birthed? Typing Rules of Concept Formation in Theoretical Physics Reasoning*. arXiv:2509.10740. https://arxiv.org/abs/2509.10740
- Kedrick, K., Levitskaya, E., & Funk, R. J. (2024). *Conceptual structure and the growth of scientific knowledge*. Nature Human Behaviour, 8, 1915–1923. https://doi.org/10.1038/s41562-024-01957-x
- Liang, T., Lin, Y., Li, J., Lin, G., & Wang, Q. (2025). *Incremental cognitive learning approach based on concept reduction*. International Journal of Approximate Reasoning, 179, 109359. https://doi.org/10.1016/j.ijar.2024.109359
- Cory-Wright, R., Cornelio, C., Dash, S., El Khadir, B., & Horesh, L. (2024). *Evolving scientific discovery by unifying data and background knowledge with AI Hilbert*. Nature Communications, 15, 5922. https://doi.org/10.1038/s41467-024-50074-w
- Wetzel, M., & Kurtz, K. J. (2025). *Featural relations in concept learning and generalization*. Cognition, 261, 106147. https://doi.org/10.1016/j.cognition.2025.106147

These works motivate specific representational and discovery mechanisms. They do not prove that IThink has implemented concept formation or discovered a validated scientific theory.
