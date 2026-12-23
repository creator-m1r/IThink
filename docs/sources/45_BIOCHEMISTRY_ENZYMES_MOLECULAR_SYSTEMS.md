# Research 45 — Biochemistry, Enzymes, Biomolecular Structure & Molecular Systems

## Scope and evidence status

Selected authoritative terminology, curated molecular resources and peer-reviewed reviews supporting AL-457. This is a design dossier, not a systematic review, meta-analysis, new protein structure determination, biochemical experiment, clinical assessment or independent reproduction.

## Core sources

1. **IUPAC Gold Book (2025), “Michaelis–Menten mechanism,” M03893.** Defines the simplest mechanism explaining Michaelis–Menten kinetics and explicitly notes that more complicated mechanisms can yield the same kinetic form; therefore the curve alone does not prove the simple mechanism. https://goldbook.iupac.org/terms/view/M03893
2. **IUPAC Gold Book (2025), “Michaelis–Menten kinetics,” M03892.** Defines the observed saturation relationship and distinguishes kinetic conditions; KM is a dissociation constant only under the special rapid-equilibrium condition, not generally. https://goldbook.iupac.org/terms/view/M03892
3. **RCSB Protein Data Bank (PDB), “About RCSB PDB.”** Global open-access archive of experimental and integrative 3D structures for proteins, DNA and RNA, with biological assemblies and structure metadata. https://www.rcsb.org/pages/about-us/index
4. **RCSB PDB, “Ligands.”** Explains ligand roles, binding pockets, cofactors, inhibitors and the relationship between ligand binding and biomolecular function; functional relevance requires examination and validation. https://www.rcsb.org/docs/exploring-a-3d-structure/ligands
5. **UniProt Knowledgebase (UniProtKB), resource description and API documentation.** Protein sequence/function annotations, curated Swiss-Prot versus unreviewed TrEMBL records, evidence attribution, stable accessions, sequence features and cross-references. https://www.uniprot.org/uniprot and https://www.uniprot.org/api-documentation/
6. **Montserrat-Canals, Cordara & Krengel (2025), “Allostery,” Quarterly Reviews of Biophysics 58, e5.** Review of allosteric communication from distinct ligand sites to functional sites, molecular coupling and regulatory context. DOI: 10.1017/S0033583524000209. https://doi.org/10.1017/S0033583524000209
7. **Srinivasan (2022; first published 2021), “A guide to the Michaelis–Menten equation: steady state and beyond,” FEBS Journal 289, 6086–6098.** Reviews rapid-equilibrium and steady-state assumptions and the interpretation limits of the equation. DOI: 10.1111/febs.16124. https://doi.org/10.1111/febs.16124
8. **“Exploring Emergent Properties in Enzymatic Reaction Networks: Design and Control of Dynamic Functional Systems” (2024).** Review of enzymatic reaction network topology, kinetic assumptions, cooperativity and non-equilibrium extensions. https://pmc.ncbi.nlm.nih.gov/articles/PMC10941194/
9. **“High-order Michaelis-Menten equations allow inference of hidden kinetic parameters in enzyme catalysis” (2025), Nature Communications.** Demonstrates how extended kinetic formulations can infer hidden parameters; motivates preserving model order, assumptions and parameter identifiability. https://www.nature.com/articles/s41467-025-57327-2
10. **RCSB PDB-101, “Small Molecule Ligands.”** Explains standardized chemical-component identifiers for ligands, cofactors, metabolites and other small molecules in macromolecular structures. https://pdb101.rcsb.org/learn/guide-to-understanding-pdb-data/small-molecule-ligands

## Architectural deductions

- The Michaelis–Menten equation is an observed kinetic form; it does not uniquely establish the textbook two-step mechanism.
- KM is not universally a substrate dissociation constant; interpretation depends on kinetic assumptions.
- Structure archives provide valuable coordinates but each structure is conditional on method, construct, sample, assembly and resolution/confidence.
- Ligand proximity and binding pose are not sufficient alone to establish a biological function or causal regulatory mechanism.
- Curated and computational protein annotations must preserve distinct evidence status.
- Allostery is best represented through state-dependent molecular coupling and conformational populations, not a single assumed rigid pathway.
- Enzyme activity, catalytic efficiency and in-vivo pathway flux are different levels of description.
- Biochemical reaction networks can show emergent behavior from topology, kinetics, feedback and non-equilibrium context; a pathway diagram alone does not establish those dynamics.

## Evidence limitations

- Database records are not all equally validated; review status, method and evidence attribution must be retained.
- A structural model is not a complete molecular movie or proof of a catalytic mechanism.
- Kinetic parameters depend on enzyme preparation, substrate regime, assay conditions and model assumptions.
- The 2025 allostery and kinetic literature informs representation choices but does not validate any IThink implementation.
- No protein structure calculation, molecular-dynamics simulation, enzyme assay, metabolic flux measurement or independent reproduction was performed for this specification.
