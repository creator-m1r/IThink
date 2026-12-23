# Research 101 — Cross-representation identity, provenance, product lifecycle and invariance

**Purpose:** research basis for AL-AR04-513.  
**Interpretation rule:** these sources provide conceptual models, standards scope and research examples. They do not prove that IThink implements these capabilities or that any particular physical correspondence is correct.

## 1. W3C PROV-O: provenance ontology

**W3C Recommendation, 30 April 2013.**  
https://www.w3.org/TR/prov-o/

PROV-O defines a common vocabulary around Entity, Activity and Agent, with relations for usage, generation, derivation, attribution, association and delegation. AL-513 uses this as an interoperability and conceptual reference for lineage: a generated CAD export, image, report or converted mesh should retain its generating activity and source entities where the source system can provide them. PROV-O is not adopted as a new canonical IThink registry; owner-controlled lineage remains in AL-199 and the relevant source systems.

## 2. W3C PROV Primer

https://www.w3.org/TR/prov-primer/

The primer distinguishes entities, activities, agents, usage, generation, derivation, revision, time and alternate/specialized entities. It explains that a revised document is a new entity linked to its predecessor and that multiple descriptions may represent different perspectives. This is directly relevant to distinguishing artifact identity, artifact revision, view and referent identity. AL-513 does not treat derivation as equivalence: an artifact can be derived from another while losing or changing relevant information.

## 3. W3C PROV Data Model

https://www.w3.org/TR/prov-dm/

PROV-DM formalizes derivation as transformation, update or construction based on a prior entity and stresses that derivation implies influence, not necessarily full preservation. AL-513 adopts the distinction between provenance and semantic equivalence: knowing how a representation was produced is necessary for audit but does not by itself establish accuracy, identity or losslessness.

## 4. ISO 10303-239:2024 — Product Life Cycle Support

https://www.iso.org/standard/78832.html

The standard's published scope includes complex product definition/support, through-life configuration change management, parts and their versions, definitions, documentation, approvals, multiple product structure views and assembly shape representation. This supports the engineering need to preserve product configuration, version and view distinctions across a lifecycle. AL-513 does not claim conformance or reproduce the standard's full information model; implementation would require licensed/authoritative standard access and domain-specific mapping.

## 5. ISO/TS 10303-1292:2024 — AP239 Product Definition Information

https://www.iso.org/standard/89654.html

The published scope includes parts, versions, definitions, assigned identifiers and aliases, characterization views of a part version, product identity and relationships between product versions. This informs the separation of product type, part identity, version identity, alias identity and characterization view. An identifier's namespace and issuing authority must remain explicit.

## 6. ISO/TS 10303-1231:2024 — Product Data Management

https://www.iso.org/standard/89646.html

The published scope includes identification, versioning, structures, transformations, approvals, work orders, effectivities, classification and properties. This supports lifecycle-aware correspondence rather than a flat file-to-file matching approach. AL-513 uses it as a reference for required distinctions, not as evidence that an implementation conforms to AP239.

## 7. Basic Formal Ontology 2.0 — official ontology source

https://github.com/BFO-ontology/BFO-2020/blob/master/21838-2/owl/bfo-core.ttl

BFO distinguishes continuants, which persist through time while maintaining identity, from occurrents, which unfold in time. This provides a useful ontological distinction between enduring entities and processes/events. It does not settle every engineering identity criterion: replacement of parts, repair, assembly, institutional identity and lifecycle configuration still require domain-specific rules and owner decisions.

## 8. Towards Representing Change in the BFO (2025)

https://pmc.ncbi.nlm.nih.gov/articles/PMC12423956/

The paper develops an account of change as an occurrent happening to a continuant within a process, including changes in dependent entities and relations. This reinforces the need to represent a change event separately from the entity that undergoes it. AL-513 therefore distinguishes object change, component replacement, representational edit and measurement-method change rather than collapsing all into a generic revision.

## 9. Design and Development of an Extensible 3D-Model-Based Digital Twin Framework for the Middle-of-Life Phase of Product-Lifecycle-Management

https://duepublico2.uni-due.de/servlets/MCRFileNodeServlet/duepublico_derivate_00087484/Diss_Wei.pdf

The work discusses a product data foundation using a 3D product model with hierarchical structure and extensions for material, sensor and process information, emphasizing persistent part identifiers and lifecycle use. It is an engineering research example, not a universal architecture or normative standard. AL-513 uses it to motivate stable part references and the need to distinguish the product definition from evolving operational evidence.

## 10. ISO/TS 10303-4439:2025 — Product Life Cycle Support application domain model

https://www.iso.org/standard/91589.html

The published scope describes product life-cycle support, complex product definitions, maintenance, through-life configuration change management, part versions and multiple product structure views. This is a current standards reference for lifecycle continuity and multiple views. AL-513 remains an assurance contract and does not claim ISO conformity.

## 11. Synthesis and limits

The sources converge on several useful distinctions:
- provenance describes how an artifact came to exist and who/what participated;
- versioning describes change in an information artifact or product definition;
- product lifecycle management tracks configuration and effectivity over time;
- ontology distinguishes enduring entities from processes and changes;
- multiple views can refer to a shared object without becoming one merged representation.

They do **not** justify the following shortcuts:
- provenance = truth;
- derivation = equivalence;
- same product type = same manufactured instance;
- same geometry = same physical object;
- same physical referent = same state at every time;
- standard data model = validated physical digital twin;
- visual or semantic agreement = metrological agreement.

AL-513 therefore requires property-level, scope-bounded decisions with exact revisions and owner receipts. Scientific and engineering claims remain limited to the evidence actually available.
