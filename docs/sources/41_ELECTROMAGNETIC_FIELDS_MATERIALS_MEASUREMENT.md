# Research 41 — Electromagnetic Fields, Energy, Materials & Measurement

## Scope and evidence status

Selected educational, technical and metrology sources supporting the AL-453 design. This dossier is not a systematic review, standards certification, safety assessment or independent reproduction. Check current standards and equipment-specific requirements before implementation or experiment.

## Core sources

1. **Haus, H. A. & Melcher, J. R. (1989), Electromagnetic Fields and Energy.** MIT OpenCourseWare open textbook. Chapter 1 covers Lorentz force, charge/current density, Gauss, Ampere, charge conservation, Faraday induction and magnetic-flux continuity. https://www.ocw.mit.edu/courses/res-6-001-electromagnetic-fields-and-energy-spring-2008/pages/chapter-1/
2. **MIT OpenCourseWare, Electromagnetic Fields and Energy, Chapter 11: Energy, power flow, and forces.** Poynting theorem, field energy storage, induction/dielectric heating, hysteresis losses and electromagnetic forces. https://www.ocw.mit.edu/courses/res-6-001-electromagnetic-fields-and-energy-spring-2008/pages/chapter-11/
3. **MIT OpenCourseWare, Electromagnetic Fields and Energy, Chapter 12: Electrodynamic fields.** Superposition, transient and sinusoidal response, antenna radiation, Poynting theorem, radiation resistance, plane waves and conducting boundaries. https://www.ocw.mit.edu/courses/res-6-001-electromagnetic-fields-and-energy-spring-2008/pages/chapter-12/
4. **Geyer, R. G. (1990), NIST Technical Note 1338, Dielectric Characterization and Reference Materials.** Documents dielectric metrology, anisotropy, polarization, dispersion, relaxation, temperature effects, sample homogeneity and measurement fixtures. https://nvlpubs.nist.gov/nistpubs/Legacy/TN/nbstechnicalnote1338.pdf
5. **Tougaw, D. (2018), Applied Electromagnetic Field Theory.** Open textbook covering electrostatics, magnetostatics, induction, Maxwell equations, wave propagation, transmission lines and antennas; CC BY-NC 4.0. https://scholar.valpo.edu/engineering_oer/1/
6. **Ellingson, S. W. (2016), Antenna Fundamentals, in Radio Systems Engineering.** Antenna radiation/reception, patterns, polarization, impedance matching and coupling; DOI 10.1017/CBO9781107705852.003. https://doi.org/10.1017/CBO9781107705852.003
7. **MIT OpenCourseWare 6.013, Electromagnetics and Applications, Spring 2009, Chapter 2.7: Power and energy in time/frequency domains; Poynting theorem.** https://ocw.mit.edu/courses/6-013-electromagnetics-and-applications-spring-2009/MIT6_013S09_chap02.pdf

## Architectural deductions

- Maxwell relations, charge continuity and boundary conditions are the constraint backbone; formula selection must preserve regime and orientation.
- Field quantities E/D and H/B are not interchangeable. Material constitutive laws mediate their relations.
- Real materials may be anisotropic, dispersive, nonlinear, lossy, inhomogeneous and history-dependent; sample and fixture characterization matter.
- Poynting energy flow, field storage, work on charges and dissipation connect field reasoning to AL-452.
- Radiation, transmission-line behavior and near/far-field distinctions require geometry and frequency, not component labels alone.
- Numerical convergence, measured agreement, model applicability and safety certification are distinct evidence levels.

## Evidence limitations

- MIT OCW and the Valparaiso open text are educational sources, not current electrical installation or EMC standards.
- NIST TN 1338 is a 1990 technical note; use it for metrology concepts, not as a current specification or a source of universal material constants.
- The selected sources do not validate any IThink implementation, device design, EMC compliance or exposure safety.
- High-voltage, RF, microwave, laser, pulsed-power and strong-magnetic-field experiments require current regulations, equipment manuals and qualified safety review.
