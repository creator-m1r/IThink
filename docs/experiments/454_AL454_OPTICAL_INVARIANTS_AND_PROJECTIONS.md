# AL-454 — Invariants and Read-Only Projections

## 63 invariants

1. Every optical model declares source, spectrum, geometry, medium and detector or target.
2. Optical wavelength and frequency preserve their relation in the declared propagation medium.
3. Spectral bandwidth and temporal envelope are not silently replaced by monochromatic assumptions.
4. Ray, wave and photon descriptions are selected by explicit applicability conditions.
5. Rays are mathematical propagation constructs and are not literal photon trajectories.
6. Optical quantities preserve SI units, spectral basis and reference conventions.
7. Radiometric quantities remain distinct from photometric quantities.
8. Photometric quantities preserve the applicable human visual weighting function.
9. Refractive index is linked to wavelength, temperature, material state and uncertainty.
10. Phase, group delay and energy propagation are not conflated in dispersive media.
11. Reflection/transmission preserves incidence angle, polarization and interface properties.
12. Fresnel s/p polarization bases and phase conventions are explicit.
13. Absorption, scattering, reflection and collection losses remain distinguishable.
14. Optical path length includes refractive index and geometric path.
15. Polarization basis transformations preserve handedness and coordinate orientation.
16. Jones calculus is not applied as a complete description of depolarizing fields.
17. Stokes/Mueller representation preserves partial polarization and depolarization.
18. Birefringence preserves optic-axis orientation and wavelength dependence.
19. Optical activity is not conflated with linear birefringence.
20. Interference requires compatible coherence, phase and polarization conditions.
21. Incoherent intensities are not added as if they were coherent field amplitudes.
22. Temporal and spatial coherence remain distinct properties.
23. Diffraction regime preserves aperture, wavelength and propagation distance.
24. Scalar diffraction approximations declare when vector effects may matter.
25. Fourier-optics transfer functions preserve coherent/incoherent imaging distinction.
26. Point-spread, optical-transfer and modulation-transfer functions remain distinct.
27. Image formation includes illumination, optics, object interaction and detector response.
28. Paraxial and thin-lens assumptions are not applied outside their validity.
29. Optical aberrations are not reduced to a single unqualified image-quality score.
30. Sampling, pixel pitch, aliasing and detector bandwidth are preserved.
31. Focus, depth of field, aperture and magnification retain their definitions and conditions.
32. Fiber/waveguide models preserve modes, index profile, wavelength and coupling conditions.
33. Laser models preserve linewidth, coherence, modes, pulse and operating state.
34. Photon energy and photon count are not conflated with classical field amplitude.
35. Photon detection statistics preserve detector efficiency, dark counts and readout noise.
36. Spectroscopy preserves wavelength calibration, resolution, background and path length.
37. Color representation preserves illuminant, observer and color-space/profile conditions.
38. Optical material properties reuse AL-451 sample and process lineage.
39. Electromagnetic optical field descriptions remain consistent with AL-453.
40. Optical energy balance reconciles with AL-452 without double counting.
41. Spatial and temporal optical geometry remains compatible with AL-449.
42. Image evidence is not treated as direct unmediated world truth.
43. Measurement records preserve calibration, traceability and environmental conditions.
44. Instrument uncertainty includes alignment, aperture, detector and sampling contributions.
45. Numerical convergence is not treated as physical validation.
46. Model selection preserves validity range and unresolved alternative descriptions.
47. Nonlinear optical models declare intensity, wavelength, pulse and material regime.
48. Scattering models preserve particle/surface scale and collection geometry.
49. Absorbed optical energy is linked to thermal/material effects with a declared boundary.
50. Laser/UV/intense optical exposure safety is not inferred from simulation.
51. Real-world optical alignment and hazardous-source operation require AL-417 authorization.
52. Scientific experiment design remains under AL-429.
53. Durable optical knowledge promotion remains under AL-413 governance.
54. Contradictory optical evidence triggers dependency-aware AL-443 revision.
55. Claims preserve observed, inferred, assumed, fitted and simulated status.
56. Alternative optical models remain available when evidence cannot discriminate them.
57. Negative results and detection limits are preserved.
58. Derived conclusions preserve equations, source versions and provenance.
59. All 96 scenarios remain NOT_STARTED until actually executed.
60. No CI or GitHub Actions run is required or implied.

61. Optical coordinate transforms preserve reference frames, handedness and calibrated alignment.
62. Optical forward models and image-derived hypotheses remain separate from canonical scene state.
63. All validation scenarios remain NOT_STARTED until executed; no CI or GitHub Actions run is required or implied.

## 10 read-only projections

### IM454-P01 — Optical source and spectrum

Source type, spectral distribution, bandwidth, spatial profile and temporal envelope.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM454-P02 — Ray and optical-path geometry

Ray bundles, refractive media, optical path, interfaces and coordinate frames.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM454-P03 — Wavefront, phase and coherence

Complex field, phase, coherence, diffraction regime and wavefront uncertainty.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM454-P04 — Polarization and anisotropic media

Polarization state/basis, birefringence, optical activity and material lineage.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM454-P05 — Image formation and aberration

Optical train, PSF, OTF, MTF, aberrations, focus and sampling.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM454-P06 — Fiber, waveguide and laser state

Modes, coupling, dispersion, resonator state, linewidth and pulse parameters.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM454-P07 — Photon detection and radiometry

Photon statistics, detector responsivity, noise, radiometric/photometric quantities.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM454-P08 — Spectroscopy, scattering and color

Spectral calibration, interaction mechanisms, angular scattering and observer conditions.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM454-P09 — Energy and optical material interaction

Incident/reflected/transmitted/absorbed/scattered/emitted energy and thermal coupling.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

### IM454-P10 — Metrology, safety and provenance

Calibration, uncertainty, numerical validation, AL-417 authorization and AL-413/443 trace.

**Access:** read-only projection over canonical AL-423 and owner-managed records.

## Ownership rule

These projections are task-scoped read-only views. They do not create a second canonical optical graph, ray database, image store, instrument registry or simulation engine.
