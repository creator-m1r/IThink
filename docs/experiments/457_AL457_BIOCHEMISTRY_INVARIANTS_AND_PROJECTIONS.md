# AL-457 — Invariants and Read-Only Projections

## 63 invariants

1. Biochemical models declare organism, compartment, preparation and assay context.
2. Biomolecule identity preserves sequence, accession, isoform, construct and version.
3. Sequence variants, mutations, truncations and tags are not silently merged.
4. Protein composition preserves covalent modifications and disulfide state.
5. Protonation, ligand occupancy, metal state and oligomeric composition are explicit.
6. Experimental structures and computed models retain distinct evidence labels.
7. Structure records preserve method, resolution/confidence, assembly and missing regions.
8. A static structure is not treated as a complete conformational ensemble.
9. Sequence similarity or fold similarity alone does not prove identical function.
10. Functional annotations preserve evidence attribution and review status.
11. Observed, modeled and hypothesized ligands remain distinct.
12. Ligand identity includes chemical state, protonation and relevant stereochemistry.
13. Binding affinity is distinct from association/dissociation kinetics.
14. Binding occupancy is distinct from catalytic activity or biological effect.
15. Structural contact is not sufficient proof of functional binding.
16. Binding models preserve stoichiometry, cooperativity and assay conditions.
17. Active-site assignments preserve experimental and computational provenance.
18. Proximity to a catalytic residue does not prove catalytic necessity.
19. Catalytic cycles preserve enzyme regeneration and enzyme-state identity.
20. Enzyme-bound intermediates are linked to AL-456 reaction-step semantics.
21. Michaelis–Menten-shaped kinetics do not uniquely identify the two-step mechanism.
22. Rapid-equilibrium and steady-state assumptions are explicitly distinguished.
23. KM is not automatically equated with a substrate dissociation constant.
24. kcat, KM and kcat/KM retain units, conditions and active-enzyme assumptions.
25. Enzyme activity in vitro is not automatically in-vivo metabolic flux.
26. Inhibition modes remain alternative models when data do not uniquely identify them.
27. Irreversible and time-dependent inhibition are not forced into equilibrium models.
28. Allosteric models preserve conformational ensembles and coupling assumptions.
29. Cooperativity is not presumed from a nonlinear curve without model comparison.
30. Conformational selection and induced fit remain distinguishable hypotheses.
31. Protein dynamics preserve timescale, sampling and model limitations.
32. Folding stability, folding kinetics and aggregation propensity remain distinct.
33. Post-translational modifications preserve site, occupancy and biological context.
34. Cofactor identity, redox state, binding strength and regeneration are explicit.
35. Multisubstrate mechanisms preserve substrate order and coupled products.
36. Membrane topology, orientation and lipid environment accompany membrane enzyme claims.
37. Localization and co-complex evidence do not alone prove direct functional interaction.
38. Pathway topology is distinct from measured or validated pathway flux.
39. Flux estimates preserve isotope, stoichiometric and model assumptions.
40. Metabolic control is not assigned to one enzyme without system-level evidence.
41. ATP/GTP, redox and ion-gradient coupling preserve stoichiometry and boundaries.
42. Energy accounting reconciles with AL-452 without duplicate energy stores.
43. Chemical transformations remain linked to AL-456 and molecular states to AL-455.
44. Condition dependence across pH, temperature, ionic strength and redox state is explicit.
45. Regulatory mechanisms preserve their time scale and compartment context.
46. Mutational effects distinguish direct mechanism from expression/stability confounds.
47. Multiple evidence streams retain source-specific uncertainty and provenance.
48. Negative evidence preserves assay sensitivity and detection limits.
49. Model fit is not equated with independent predictive validation.
50. Biochemical network dynamics preserve initial conditions and parameter uncertainty.
51. Alternative models and non-identifiability remain explicit.
52. Predictions specify conditions and discriminating observations.
53. Clinical claims are outside the authority of this biochemical specification.
54. Real-world biological interventions require qualified review and AL-417 authorization.
55. Durable knowledge promotion remains under AL-413 governance.
56. Contradictions trigger AL-443 dependency-aware revision.
57. Claim confidence and evidence calibration remain under AL-421.
58. Scientific experiment design remains under AL-429.
59. Canonical physical and biological state remains under AL-423.
60. Task-scoped projections do not create duplicate protein, pathway or biochemical databases.
61. All validation scenarios remain NOT_STARTED until actually executed.
62. No CI or GitHub Actions run is required or implied.

63. Biochemical explanations preserve explicit bridges between molecular, enzyme, pathway and cellular scales; no scale transition is treated as self-evident.

## 10 read-only projections

### IM457-P01 — Biomolecule identity and provenance

Sequence/accession/version, organism, isoform, construct, modifications and evidence lineage.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM457-P02 — Structure evidence and conformational ensemble

Experimental/computed structure provenance, assembly, confidence, missing regions, alternative states and sampling limits.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM457-P03 — Ligand and binding context

Ligand identity, chemical state, binding site, occupancy, affinity, kinetics, stoichiometry and assay conditions.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM457-P04 — Enzyme active site and catalytic cycle

Catalytic residues, cofactors, metal states, enzyme intermediates, reaction steps and regeneration.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM457-P05 — Enzyme kinetic models and parameters

Rate law, kcat, KM, kcat/KM, inhibition/cooperativity alternatives, assumptions and parameter uncertainty.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM457-P06 — Allostery and conformational regulation

Allosteric sites, effector occupancy, state populations, coupling models and evidence.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM457-P07 — Protein stability and modifications

Folding/misfolding, aggregation, PTMs, stability conditions, chaperone and quality-control context.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM457-P08 — Pathway topology and metabolic flux

Pathway reactions, compartments, branch points, flux estimates, isotope evidence and uncertainty.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM457-P09 — Energy and transport coupling

ATP/GTP, redox carriers, ion gradients, membrane transport, mass balance and AL-452 links.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

### IM457-P10 — Evidence, uncertainty and governance

Cross-modal evidence, competing models, identifiability, validation status, owner boundaries and authorization.

**Access:** read-only task-scoped projection over AL-423 and owner-managed records.

## Ownership rule

These projections are task-scoped read-only views. They do not create a second canonical biomolecule registry, protein database, pathway store, kinetic engine, biological World Model or durable memory system.
