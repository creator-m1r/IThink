# Research 40 — Thermodynamics, Energy Balances, Heat Transfer & Exergy

## Scope and evidence status

Selected primary and authoritative teaching/reference sources supporting terminology and design constraints for AL-AR04-452. This is not a systematic review, meta-analysis, engineering standard certification or independent reproduction. Use the current edition and verify domain applicability before implementing any equation or correlation.

## Core sources

1. **IUPAC Gold Book — internal energy (I03103), Compendium of Chemical Terminology, 5th ed. (2025).** Defines internal energy and the stated convention \(\Delta U=q+w\), with heat supplied to and work performed on the system. https://goldbook.iupac.org/terms/view/I03103
2. **IUPAC Gold Book — entropy (E02149), 5th ed. (2025).** Thermodynamic and statistical descriptions of entropy. https://goldbook.iupac.org/terms/view/E02149
3. **IUPAC Gold Book — chemical potential (C01032), 5th ed. (2025).** Defines chemical potential as partial molar Gibbs energy under specified conditions. https://goldbook.iupac.org/terms/view/C01032
4. **U.S. Department of Energy, DOE-HDBK-1012/1-92, Fundamentals Handbook: Thermodynamics, Heat Transfer, and Fluid Flow, Vol. 1.** System/control-volume energy accounting, first law, open systems, mass-flow energy and heat exchangers. https://www.energy.gov/sites/default/files/2026-04/DOE-HDBK-1012-92_VOL1.pdf
5. **NASA Glenn Research Center — First Law: Internal Energy.** Clear distinction between state internal energy and path-dependent heat/work, with an explicit sign convention. https://www1.grc.nasa.gov/beginners-guide-to-aeronautics/first-law-internal-energy/
6. **ASHRAE Handbook—Fundamentals, 2021, Chapter 2: Thermodynamics and Refrigeration Cycles.** Engineering control-volume energy balances, flow enthalpy and steady-flow assumptions. https://handbook.ashrae.org/handbooks/F21/IP/f21_ch02/f21_ch02_ip.aspx
7. **OpenStax College Physics 2e, §15.1, The First Law of Thermodynamics.** Introductory explanation of heat/work distinction and sign conventions. https://openstax.org/books/college-physics-2e/pages/15-1-the-first-law-of-thermodynamics
8. **Feynman Lectures on Physics, Vol. I, Ch. 44: The Laws of Thermodynamics.** Conceptual presentation of first-law accounting and heat/work transfer. https://www.feynmanlectures.caltech.edu/I_44.html
9. **Loper, D. E. (2017), Geophysical Waves and Flows, Appendix E: Thermodynamics.** Overview of zeroth, first and second laws and irreversibility. https://www.cambridge.org/core/books/geophysical-waves-and-flows/thermodynamics/62783D3338A6C5BF81310F1A30386F71

## Architectural deductions

- Preserve convention explicitly: IUPAC internal-energy entry uses heat into and work on the system; NASA/OpenStax use heat into and work by the system in their displayed first-law form. They are compatible under sign conversion, not interchangeable without it.
- Treat energy balance as a boundary-specific accounting relation. Open systems require mass-flow terms; transient systems require accumulation.
- Keep heat/work as process quantities and internal energy/enthalpy/entropy as state quantities.
- The second law constrains process direction and irreversibility; energy conservation alone cannot characterize useful work potential.
- Thermodynamic potential and chemical potential can inform equilibrium/direction under conditions, but do not determine reaction rate or mechanism.
- Heat-transfer correlations require geometry, material/fluid properties, flow regime and validated applicability ranges.
- Exergy is reference-environment dependent and is not an additional conserved energy store.

## Evidence limitations

- Handbook and textbook sources are foundational, not substitutes for current industrial standards or equipment-specific manuals.
- The selected sources do not validate any IThink implementation or a specific machine design.
- High-temperature, pressure, electrical, cryogenic, battery and chemical systems require domain-specific risk controls and AL-417 authorization.
