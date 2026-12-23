# Research 46 — Cell Biology, Cellular Organization & Dynamic Living Systems

## Scope and evidence status

Selected authoritative ontologies, curated pathway resources and peer-reviewed cell-biology reviews supporting AL-458. This is a design dossier, not a systematic review, meta-analysis, new cell atlas, live-cell experiment or independent reproduction.

## Core sources

1. **Cell Ontology (CL), current ontology and documentation.** Community-maintained OBO Foundry ontology for cell types, with versioned OWL/OB0/JSON distributions and links to anatomy and gene-function ontologies. https://cell-ontology.github.io/
2. **Tan et al. (2025), “The Cell Ontology in the age of single-cell omics.”** Describes the role of standardized cell-type ontology in modern single-cell data integration. DOI: 10.48550/arXiv.2506.10037. https://doi.org/10.48550/arXiv.2506.10037
3. **Gene Ontology Consortium, Gene Ontology overview and documentation.** Defines Molecular Function, Biological Process and Cellular Component and the evidence-attributed annotation model. https://www.geneontology.org/docs/ontology-documentation/
4. **Gene Ontology, GO-CAM documentation.** Causal Activity Models connect gene-product annotations into structured activity models with relations and causal context. https://geneontology.org/docs/go-cam/
5. **Reactome User Guide and Data Model.** Expert-curated biological reactions, molecular entities, catalysts, regulators, compartments and pathways; reaction events include binding, activation, translocation, degradation and transport. https://reactome.org/documentation/userguide and https://reactome.org/documentation/data-model
6. **Joshi-Tope et al. / Reactome Cytomics documentation.** Demonstrates representation of cells, cell types, developmental steps, lineage paths, tissue context and molecular markers in a pathway/event data model. https://reactome.org/documentation/userguide/cytomics
7. **Voeltz et al. (2024), “Making the connection: How membrane contact sites have changed our view of organelle biology,” Cell 187, 257–270.** Review of organelle contact sites and their roles in signaling, lipid metabolism, organelle dynamics and stress responses. DOI: 10.1016/j.cell.2023.11.040. https://doi.org/10.1016/j.cell.2023.11.040
8. **Casas & Dickson (2025), “Channels, Transporters, and Receptors at Membrane Contact Sites,” Function.** Review of channels, transporters and receptors at membrane contact sites, including calcium signaling and homeostasis. DOI: 10.1177/25152564241305593. https://doi.org/10.1177/25152564241305593
9. **Kroll & Renkawitz (2024), “Principles of organelle positioning in motile and non-motile cells,” EMBO Reports 25, 2172–2187.** Review of spatial organization and organelle positioning in cell function. DOI: 10.1038/s44319-024-00135-4. https://doi.org/10.1038/s44319-024-00135-4
10. **Joshi et al. (2024), “Emergent Spatiotemporal Organization in Stochastic Intracellular Transport Dynamics,” Annual Review of Biophysics 53, 193–220.** Review of intracellular transport as a stochastic, spatially and temporally organized process in crowded active cytoplasm. DOI: 10.1146/annurev-biophys-030422-044448. https://doi.org/10.1146/annurev-biophys-030422-044448
11. **“Biological Basis of Cell Trafficking: A General Overview” (2025), Journal of Inherited Metabolic Disease.** Reviews membrane trafficking, autophagy, cytoskeleton-based transport and membrane contact sites as connected processes. https://pmc.ncbi.nlm.nih.gov/articles/PMC11700728/

## Architectural deductions

- Cell Ontology provides a shared vocabulary, not a proof that a sample's biological identity is correctly assigned.
- GO separates molecular function, biological process and cellular component; GO annotations are evidence-bearing assertions, and GO-CAM supports causal activity representation.
- Reactome represents biological events with physical entities, compartments, catalysts and regulators; this supports event-centered modeling but does not make every pathway diagram a direct observation of a particular cell.
- Membrane contact sites revise the simplistic view of isolated organelles: organelles communicate through direct, non-fused contacts as well as vesicular and diffusional routes.
- Organelle positioning and intracellular transport are spatially organized, stochastic and condition-dependent.
- Cellular transport, trafficking and signaling require explicit time, compartment, cargo, driving force and uncertainty.
- Single-cell and spatial-omics integration needs standardized cell-type semantics while preserving assay and sampling limitations.

## Evidence limitations

- Ontology terms and curated pathway annotations are not equivalent to direct measurements in a specific sample.
- Cell-type labels can be ambiguous, context-dependent and revised as evidence improves.
- Imaging-derived structures and trajectories are affected by resolution, sampling, labeling, phototoxicity, segmentation and tracking errors.
- Intracellular transport is stochastic; deterministic trajectories should not be assumed without evidence.
- This dossier does not validate any IThink runtime or cell model. No cell culture, genetic perturbation, microscopy experiment, omics experiment or independent reproduction was performed.
