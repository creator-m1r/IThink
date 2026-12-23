# Research 42 — Optics, Photons, Photometry & Optical Metrology

## Scope and evidence status

Selected educational, metrology and technical sources supporting AL-454. This is a design dossier, not a systematic review, meta-analysis, safety assessment, standards certification or independent reproduction.

## Core sources

1. **TU Delft, Interactive Optics (open interactive textbook).** Advanced undergraduate and beginning graduate treatment of geometrical optics, wave optics, interference, diffraction, polarization, Fourier optics and imaging. https://interactivetextbooks.tudelft.nl/interactive-optics/
2. **NIST, Photometry.** Defines photometry as visible-band measurement weighted by human visual response, distinguishes radiometry across spectral regions, and documents candela/photometric calibration responsibilities. https://www.nist.gov/programs-projects/photometry
3. **NIST, Optical Radiation Metrology and Standard Radiometers.** Detector-based spectral responsivity, radiometric/photometric/color scales and calibration traceability. https://www.nist.gov/programs-projects/optical-radiation-metrology-and-standard-radiometers
4. **Gbur, G. J. (2025), Electromagnetic Optics, Chapter 1: Introduction: the electromagnetic spectrum.** IOP Publishing; overview of spectrum and visible-light band within broader electromagnetic radiation. DOI 10.1088/978-0-7503-6064-7ch1. https://doi.org/10.1088/978-0-7503-6064-7ch1
5. **National Academies (2019), Manipulating Quantum Systems: An Assessment of Atomic, Molecular, and Optical Physics in the United States, Chapter 3.** Covers optical frequency, bandwidth, coherence and the role of light in AMO physics, spectroscopy and metrology. https://www.nationalacademies.org/read/25613/chapter/4
6. **Giusfredi, G. (2019), Physical Optics: Concepts, Optical Elements, and Techniques.** Springer; reflection, refraction, dispersion, geometrical/wave optics, interference, diffraction, coherence, laser beams, polarization, crystallography and anisotropy. https://doi.org/10.1007/978-3-030-25279-3
7. **Smith, F. G., King, T. A. & Wilkins, D. (2007), Optics and Photonics: An Introduction, 2nd ed.** Structured coverage of geometrical optics, wave optics, fibers, polarization, interference, diffraction, coherence, lasers, matter interaction, detection, radiometry and photometry. Wiley. https://www.wiley-vch.de/en/areas-interest/natural-sciences/physics-11ph/optics-photonics-11ph4/optics-and-photonics-978-0-470-01783-8
8. **Poon, T.-C. & Liu, J.-P., Fundamentals of Optics, sample chapter.** Electromagnetic spectrum, ray optics, wave optics and Fourier optical processing. Wiley sample. https://application.wiley-vch.de/books/sample/3527409564_c01.pdf
9. **Ghatak, A. & Thyagarajan, K., Introduction to Fiber Optics, excerpt: Basic optics.** Polarization, wave plates, reflection, interference, coherence and diffraction. Cambridge University Press excerpt. https://assets.cambridge.org/97805215/77854/excerpt/9780521577854_excerpt.pdf

## Architectural deductions

- Geometrical rays, wave fields and photon statistics are complementary descriptions with different applicability conditions; they should not be collapsed into one representation.
- Optical propagation depends on wavelength, refractive index, geometry, phase, polarization, coherence and material state.
- Image formation is a physical measurement chain, not a direct mapping from world truth to pixels.
- Radiometry and photometry differ by spectral domain and visual weighting; calibration must preserve this distinction.
- Detector spectral responsivity, sampling, noise and calibration materially affect inferred optical quantities.
- Optical energy must reconcile with electromagnetic and thermodynamic accounts; absorbed radiation can alter material state.
- Coherence, polarization, diffraction and dispersion can invalidate otherwise convenient ray/lens approximations.

## Evidence limitations

- TU Delft and textbook sources are educational references, not equipment-specific design standards.
- NIST pages describe metrology frameworks and calibration services; they do not certify a user's instrument.
- The National Academies report is a field assessment, not an optical safety standard.
- Laser, UV, high-intensity visible/IR and pulsed optical exposure require current applicable standards, equipment manuals and qualified review.
- No source validates an IThink implementation or any optical instrument built from this specification.
