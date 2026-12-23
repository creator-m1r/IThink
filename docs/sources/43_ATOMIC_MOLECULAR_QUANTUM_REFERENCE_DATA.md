# Research 43 — Atomic, Molecular & Quantum Structure

## Scope and evidence status

Selected reference, textbook and data sources supporting AL-455. This is a design dossier, not a systematic review, meta-analysis, new quantum-chemistry calculation, experimental reproduction or certification.

## Core sources

1. **NIST Atomic Spectra Database (ASD), Standard Reference Database 78, version 5.12.** Evaluated atomic spectral lines, energy levels, transition probabilities, ground states and ionization energies. Data content last updated November 2024; version and retrieval date must be preserved. https://www.nist.gov/pml/atomic-spectra-database
2. **Martin, W. C., Wiese, W. L. & Kramida, A. (2022), Atomic Spectroscopy.** Springer Handbook of Atomic, Molecular, and Optical Physics; atomic structure terminology, radiation, spectral wavelengths/intensities/line shapes, ionization energies and transition probabilities. DOI 10.1007/978-3-030-73893-8_11. https://doi.org/10.1007/978-3-030-73893-8_11
3. **NIST Atomic Spectroscopy Compendium — Atomic States, Shells and Configurations.** Quantum-number labels, shells, subshells, orbital/spin coupling and configuration representation. https://www.nist.gov/pml/atomic-spectroscopy-compendium-basic-ideas-notation-data-and-formulas/atomic-spectroscopy-10
4. **NIST Atomic Spectroscopy Compendium — Spectral Lines and Selection Rules.** Electric-dipole, magnetic-dipole and electric-quadrupole selection rules, transition strengths and probabilities. https://www.nist.gov/pml/atomic-spectroscopy-compendium-basic-ideas-notation-data-and-formulas/atomic-spectroscopy
5. **Raven, W. (2025), Atomic Physics for Everyone: An Introduction to Atomic Physics, Quantum Mechanics, and Precision Spectroscopy with No College-Level Prerequisites.** Open-access textbook covering photons, quantum numbers, energy levels, spectroscopy, electronic structure, angular momentum, hyperfine structure and isotope shifts. https://doi.org/10.1007/978-3-031-69507-0
6. **OpenStax, University Physics Volume 3, §8.5 Atomic Spectra and X-rays.** Atomic energy levels, photon energy, quantum numbers and selection rules. https://openstax.org/books/university-physics-volume-3/pages/8-5-atomic-spectra-and-x-rays
7. **NIST Chemistry WebBook, SRD 69.** Evaluated and compiled thermochemical data, IR/UV-Vis, electronic and vibrational spectra, ion energetics and diatomic molecular constants; coverage and source conditions vary. https://webbook.nist.gov/
8. **NIST Chemistry WebBook Guide.** Documents spectral data fields and diatomic molecular constants including vibrational/rotational parameters, internuclear distances, transitions and references. https://webbook.nist.gov/chemistry/guide/
9. **NIST Molecular Microwave Spectral Databases (SRD 114, 115, 117).** Rotational spectral lines, isotopologues, quantum assignments, observed frequencies, measurement uncertainty and derived molecular constants. Updated August 18, 2025. https://www.nist.gov/pml/molecular-microwave-spectral-databases
10. **NIST Diatomic Spectral Database — molecular constants and spectral line tables.** Isotopic species, rotational/hyperfine constants, dipole moments, reduced mass and assigned transition frequencies. https://www.nist.gov/pml/diatomic-spectral-database/diatomic-spectral-database-molecular-constant-and-spectral-line

## Architectural deductions

- Atomic labels depend on coupling schemes and interaction regimes; quantum numbers must not be used as unconditional tags.
- Transition selection rules are operator- and symmetry-dependent. Forbidden does not mean impossible; higher multipoles and state mixing can produce weak transitions.
- Spectral evidence is structured by state assignment, line shape, transition probability, calibration, uncertainty and reference provenance.
- Molecular spectra encode electronic, vibrational, rotational and coupled degrees of freedom; isotopic mass and centrifugal distortion alter the structure.
- Gas-phase reference data and calculated isolated structures cannot be transferred automatically to solution or condensed matter.
- Quantum models require explicit Hamiltonian, basis, approximation and measurement context; mathematical representation must remain distinct from empirical outcome.
- Micro-to-macro inference requires ensemble, phase, temperature, density and coarse-graining assumptions.

## Evidence limitations

- NIST ASD and Chemistry WebBook are curated/reference datasets with finite scope and versioned content, not complete universal catalogues.
- Textbook descriptions do not validate any IThink implementation.
- Computed molecular structures may represent one conformer or gas-phase model and may omit solvent/environment effects.
- No ab initio calculation, spectroscopic experiment, quantum-state tomography or independent reproduction was performed for this specification.
