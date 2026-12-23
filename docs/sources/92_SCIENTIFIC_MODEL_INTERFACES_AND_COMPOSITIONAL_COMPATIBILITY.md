# Research 92 — Интерфейсы научных моделей, композиционная совместимость и межмодельная интеграция

**Связанный пакет:** AL-AR04-504. **Тип:** research bibliography and synthesis.  
**Записей:** 16 источников; 16 уникальных URL; 3 synthesis records.

## Bibliography

1. **Falkenhainer, B., & Forbus, K. D. (1990). Compositional Modeling: Finding and Maintaining Abstractions. Proceedings of the AAAI Workshop on Model-Based Reasoning.**  
   URL: https://www.qrg.northwestern.edu/papers/Files/qr-workshops/QP90/Falkenhainer_1990_Compositional_Modeling_Physical_Systems.pdf  
   **Релевантность:** Compositional modeling assembles elementary domain models under explicit simplifying and operating assumptions; relevance does not guarantee sufficient accuracy.

2. **An overview of the model integration process: From pre-integration assessment to testing (2022).**  
   URL: https://pmc.ncbi.nlm.nih.gov/articles/PMC9770054/  
   **Релевантность:** Scientific model integration: metadata for variables, meanings, units, ranges, controlled vocabularies, spatial/temporal remapping and system-level testing.

3. **Foundations of a Compositional Systems Biology (2024).**  
   URL: https://pmc.ncbi.nlm.nih.gov/articles/PMC11312625/  
   **Релевантность:** Composition requires explicit interfaces, composition patterns and orchestration patterns across distributed multiscale processes.

4. **Process bigraphs and the architecture of compositional systems biology (2026).**  
   URL: https://journals.plos.org/ploscompbiol/article?id=10.1371/journal.pcbi.1014819  
   **Релевантность:** Typed process interfaces, explicit coupling, heterogeneous formalisms, scales and state semantics.

5. **The Open Modeling Foundation. Interoperability Standards.**  
   URL: https://www.openmodelingfoundation.org/standards/interoperability/  
   **Релевантность:** Interoperability questions include synchronization, APIs, shared vocabularies and compatible data types.

6. **Functional Mock-up Interface (FMI) Standard.**  
   URL: https://fmi-standard.org/  
   **Релевантность:** Standardized model-exchange and co-simulation interfaces; useful for separating component contract from orchestration/execution.

7. **Modelica Association. Modelica Language Specification.**  
   URL: https://specification.modelica.org/  
   **Релевантность:** Equation-based acausal modeling, connectors and balance/compatibility constraints.

8. **OpenMI Association. OpenMI Standard.**  
   URL: https://www.openmi.org/  
   **Релевантность:** Open model interfaces for exchanging data among environmental models with explicit time and quantity semantics.

9. **Unified Code for Units of Measure (UCUM).**  
   URL: https://ucum.org/  
   **Релевантность:** Machine-readable unit expressions and unambiguous unit semantics.

10. **QUDT Ontologies: Quantities, Units, Dimensions and Data Types.**  
   URL: https://qudt.org/  
   **Релевантность:** Formal representation of quantities, units, dimensions and data types for semantic interoperability.

11. **NIST. The International System of Units (SI).**  
   URL: https://www.nist.gov/pml/owm/metric-si/si-units  
   **Релевантность:** Authoritative SI definitions and unit relationships; supports dimensional/unit validation.

12. **ISO 80000 series. Quantities and units.**  
   URL: https://www.iso.org/standard/30669.html  
   **Релевантность:** International vocabulary and rules for quantities and units, including consistent scientific notation and dimensional interpretation.

13. **Software Frameworks for Model Composition (2014).**  
   URL: https://doi.org/10.1155/2014/492737  
   **Релевантность:** Model component specifications, interfaces, validity constraints and the fact that component validity does not imply composition validity.

14. **Steiniger, A., & Uhrmacher, A. M. (2013). Composing Variable Structure Models: A Revision of COMO.**  
   URL: https://www.scitepress.org/PublishedPapers/2013/44863/pdf/index.html  
   **Релевантность:** Component contracts, variable interfaces and intensional couplings when model structure and interfaces may change.

15. **DEVS Closure Under Coupling, Universality, and Uniqueness: Enabling Simulation and Software Interoperability from a System-Theoretic Foundation (2025).**  
   URL: https://www.mdpi.com/2073-431X/14/12/514  
   **Релевантность:** Formal source-system, experimental-frame, model and simulator separation; validity is relative to an experimental frame.

16. **Simulation Integration Platforms for Cyber-Physical Systems (2019).**  
   URL: https://cps-vo.org/sites/cps-vo.org/files/cpsvo_file_nodes/Simulation_integration_platforms_for_cyber-physical_systemspdf.pdf  
   **Релевантность:** Semantic interoperability requires interface contracts for units, update frequency and internal assumptions, not merely matching inputs/outputs.

## Synthesis records

1. **Synthesis 1 — Compatibility is richer than matching data formats**  
   The integration literature separates technical/syntactic exchange from semantic agreement and from meaningful composition. Ports need scientific meaning, dimensions, units, ranges, frames, temporal behavior and provenance. A JSON-compatible pair of values can remain scientifically incompatible.

2. **Synthesis 2 — Components valid in isolation may fail when composed**  
   Compositional modeling and model-integration frameworks emphasize assumptions, operating regimes, transformations, and target phenomena. A component's validity envelope does not automatically transfer to a coupled model. Adapters and remapping operations are model elements with their own loss, uncertainty and applicability.

3. **Synthesis 3 — Composition and orchestration must remain separate**  
   Recent multiscale modeling work distinguishes interfaces, composition/wiring, and orchestration/update order. AL-504 audits interface contracts and coupling preconditions; it deliberately does not own execution scheduling, simulation, theory synthesis or causal discovery.

## Research interpretation and limits

1. Interface metadata should preserve meaning, value structure, units, dimensions, coordinate frame, temporal semantics, validity range and provenance.
2. Syntactic interoperability, semantic interoperability and compositional interoperability are separate requirements.
3. Model coupling is a scientific claim about how subsystems interact, not merely a software wiring operation.
4. Time synchronization, update order and orchestration are distinct from static interface matching.
5. Adapters, interpolators, aggregators and coordinate transforms introduce assumptions, information loss and uncertainty that must be explicit.
6. Compatibility is necessary but not sufficient for empirical validity or explanatory adequacy.
7. The sources motivate engineering requirements; they do not prove that IThink implements or satisfies them.

## Связанные владельцы IThink

AL-137/AL137-21 (theory composition); AL-193 (causal model families); AL-436/437 (semantic resolution); AL-442 (formal verification); AL-245/030 (provenance); AL-502 (cross-source synthesis); AL-503 (explanatory obligations).