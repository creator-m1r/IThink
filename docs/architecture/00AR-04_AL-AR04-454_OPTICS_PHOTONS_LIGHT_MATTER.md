# AL-AR04-454 — Optics, Photons, Light & Interaction with Matter

**Architecture family:** AL-AR04 Unified Cognitive Architecture  
**Status:** Specification L1 — proposal for review; not an implementation claim  
**Branch:** `al-ar04-454-optics-photons-light-matter`  
**Dependency:** AL-453 (PR #217), based on AL-452  
**Owner:** Unified Cognitive Identity (AL-073), through a bounded optical-reasoning capability

## 1. Purpose

Specify how the single IThink mind understands light and optical systems across geometric, wave and photon descriptions. The capability covers optical radiation, propagation, reflection/refraction, dispersion, polarization, coherence, interference, diffraction, imaging, optical instruments, fibers, lasers, LEDs, photodetection, radiometry/photometry, spectroscopy, scattering, nonlinear optics, optical materials and machine vision.

The objective is physical and measurement understanding, not a component-label lookup. Every optical conclusion must declare source spectrum, wavelength/frequency, geometry, medium, optical regime, material model, polarization basis, detector response, provenance and uncertainty.

## 2. Architectural position and ownership

AL-454 is one capability of the existing unified cognitive identity, not a separate optics agent, independent optical World Model, canonical ray database, image store or instrument registry.

- AL-073: one continuing cognitive identity.
- AL-423: sole canonical World Model and physical-state owner.
- AL-453: electromagnetic fields, Maxwell constraints, sources, field/material interfaces and electromagnetic energy flow.
- AL-451: material composition, phase, microstructure, surfaces and condition-dependent optical properties.
- AL-452: energy accounting, heat transfer and thermodynamic state changes.
- AL-449: spatial-temporal scene geometry, coordinate frames and event relations.
- AL-448: predictive simulation and model-observation comparison.
- AL-114/115: perception and multimodal observation binding; AL-454 supplies optical formation/measurement models, not a duplicate perception pipeline.
- AL-116: stable entity identity.
- AL-118/119: retrieval and chunking.
- AL-120: typed constraints and units.
- AL-421: claim/evidence quality and calibration.
- AL-429: scientific experiment design and evidence synthesis.
- AL-442: formal inference and derivations.
- AL-443: belief revision and dependency invalidation.
- AL-413: durable knowledge governance and promotion.
- AL-417: real-world action authorization and safety controls.
- AL-435: epistemic self-state and uncertainty.
- AL-441: executive sequencing and cognitive control.

## 3. Three complementary descriptions of light

### 3.1 Geometric optics
Rays and optical path provide efficient approximations when wavelength is small relative to relevant structures and diffraction/phase effects are negligible for the question. Rays are mathematical propagation constructs, not literal photon tracks.

### 3.2 Wave optics
Complex fields, phase, coherence, interference, diffraction and polarization are required when aperture, wavelength, optical path, spatial/temporal coherence or wavefront structure affects the result. Scalar approximations must declare where vector electromagnetic effects can be neglected.

### 3.3 Photon/statistical description
Photon energy and detection statistics become important for low flux, discrete events, quantum states or quantum optical experiments. Photon language does not license assigning a classical trajectory to a photon. Classical wave and photon descriptions are complementary modeling levels, not competing universal ontologies.

The capability must choose the least complex adequate representation while preserving evidence that would require a richer model.

## 4. Optical quantities and dimensional discipline

Preserve wavelength, frequency, angular frequency, wavenumber, refractive index, optical path length, phase, group delay, spectral bandwidth, radiance, irradiance, radiant flux, radiant exposure, photon energy, photon rate, numerical aperture, étendue, focal length, f-number, magnification, wavefront error, PSF, OTF, MTF, responsivity, quantum efficiency and noise.

Radiometry and photometry must remain distinct. NIST defines photometry as visible-band measurement weighted by human visual sensitivity, while radiometry measures optical radiation across spectral regions; the respective quantities and calibration chains cannot be interchanged. [Research 42]

## 5. Material response and interfaces

Optical response is linked to AL-451 material identities and states. Preserve wavelength-dependent complex refractive index, absorption coefficient, dispersion, anisotropy, birefringence, optical activity, surface roughness, coating stack, defects, temperature, stress and microstructure. A single nominal refractive index is not a complete material model.

Reflection/transmission depends on incidence, polarization, interface geometry and complex material response. Scattering depends on feature size, wavelength and collection geometry. Color and a measured spectrum are not unique material identities.

## 6. Coherence, polarization and diffraction

The system must distinguish:
- field-amplitude superposition from incoherent intensity addition;
- temporal from spatial coherence;
- linear, circular, elliptical and spatially varying polarization;
- Jones calculus for fully polarized coherent fields from Stokes/Mueller descriptions for partially polarized or depolarizing systems;
- Fresnel from Fraunhofer diffraction regimes;
- coherent from incoherent imaging transfer functions.

Phase conventions, polarization bases, handedness, aperture, sampling and wavelength must be explicit. A diffraction-limited image is not guaranteed by an ideal lens equation.

## 7. Image formation and optical sensing

An image is the output of a physical chain: illumination/source → object interaction → propagation → optical assembly/aperture → detector → analog electronics → sampling/readout → processing. Each stage has its own uncertainty and failure modes.

Preserve optical blur, aberration, vignetting, distortion, focus, depth of field, aliasing, pixel sampling, noise, saturation, spectral response, calibration and scene occlusion. Do not treat pixels as direct, unmediated truth about the world. Perception owners AL-114/115 interpret observations; AL-454 explains optical formation and sensor physics.

## 8. Energy and safety

Optical energy balances preserve incident, reflected, transmitted, absorbed, scattered and emitted components across a declared boundary. Absorbed energy may heat or transform matter; connect to AL-452 and AL-451 without double counting.

Laser, UV, intense visible/IR, pulsed and coherent sources can present eye/skin, thermal, photochemical or fire hazards. This specification is not a procedure for constructing, aligning, modifying or operating hazardous optical equipment. Real-world exposure, alignment, energization and experiments require AL-417 authorization, qualified personnel, equipment-specific controls and applicable standards. A simulated beam or calculated exposure does not establish safety.

## 9. Model selection and validation

Select ray tracing, paraxial matrix, scalar diffraction, vector Maxwell, Fourier propagation, polarization calculus, radiative transfer or photon-statistical models according to geometry, wavelength, coherence, polarization, material response, detector and required uncertainty. Preserve model validity, sampling, boundary conditions, convergence and instrument calibration. Numerical convergence is not physical validation.

## 10. Research status

Research 42 is a selected design dossier, not a systematic review, meta-analysis, standards certification or independent reproduction. It includes a current interactive optics textbook from TU Delft, NIST photometry and optical radiation metrology resources, and peer-reviewed/technical educational treatments of optical wave phenomena. [Research 42]

## 11. Algorithms

### AL454.01 — Resolve optical phenomenon and observation task

Identify source, spectral band, propagation medium, optical elements, target object, detector and requested observable. Declare geometry, coordinate frame, time/frequency domain, spatial aperture, polarization reference and whether the question concerns image formation, energy, spectrum, phase, coherence or photon statistics.

### AL454.02 — Represent optical radiation and spectral distribution

Represent optical radiation by spectral power/radiance/irradiance distributions, bandwidth, temporal envelope, spatial profile and propagation direction. Distinguish monochromatic approximation from finite linewidth and broadband sources; preserve radiometric units and detector response.

### AL454.03 — Select ray, wave or photon description

Choose geometric rays when wavelength is small relative to relevant geometry and phase/diffraction effects are negligible; wave optics when coherence, interference, diffraction or phase matters; photon/statistical description when discrete detection, low flux or quantum state matters. Allow hybrid descriptions with explicit interfaces; no single picture is universally sufficient.

### AL454.04 — Represent rays and optical phase space

Represent rays with position, direction, wavelength, polarization and optical path, preserving reference surfaces and refractive index. Use ray bundles/phase-space distributions for finite étendue; do not treat a ray as a physical photon trajectory.

### AL454.05 — Model refraction and optical path

Apply Snell/Fermat/eikonal descriptions under declared isotropic or anisotropic medium assumptions. Preserve wavelength-dependent refractive index, interface normals, phase accumulation, total internal reflection and uncertainty; distinguish phase, group and energy propagation where dispersion matters.

### AL454.06 — Model reflection and interface response

Represent Fresnel reflection/transmission for declared incidence angle, polarization, refractive indices and complex material response. Preserve s/p bases, phase shifts, coatings, roughness and absorption; do not assume reflectance is polarization-independent.

### AL454.07 — Model absorption, transmission and optical attenuation

Track spectral absorption, transmission, scattering and path length with material state, thickness, temperature and wavelength. Distinguish bulk absorption, surface reflection, scattering and geometric collection losses; preserve measurement geometry and uncertainty.

### AL454.08 — Model dispersion and group delay

Represent refractive index and propagation constants as functions of wavelength/frequency, including group index, pulse delay, chromatic dispersion and material dispersion. Distinguish phase velocity from group velocity and avoid inferring signal-front speed from either without the appropriate causal model.

### AL454.09 — Represent polarization state

Represent linear, circular, elliptical and spatially varying polarization with a declared propagation basis. Use Jones calculus only for fully polarized coherent fields and Mueller/Stokes methods for partially polarized or depolarizing systems; preserve handedness conventions and coordinate transformations.

### AL454.10 — Model birefringence and optical activity

Represent ordinary/extraordinary indices, optic axes, retardance, polarization rotation, optical activity and stress-induced birefringence. Preserve wavelength, temperature, orientation, path length and material history; connect material properties to AL-451.

### AL454.11 — Model interference and phase relations

Combine fields with explicit phase, coherence, path difference, polarization overlap and temporal/spatial mode. Distinguish amplitude interference from incoherent intensity addition; preserve phase references and uncertainty.

### AL454.12 — Model temporal and spatial coherence

Represent coherence functions, coherence time/length, bandwidth, source linewidth, spatial mode and mutual coherence. Distinguish coherent, partially coherent and incoherent illumination; do not infer coherence from source labels alone.

### AL454.13 — Model diffraction and aperture propagation

Apply Fresnel/Fraunhofer, scalar diffraction or vector electromagnetic methods according to aperture, wavelength, numerical aperture and boundary conditions. Preserve near/far-field criteria, finite aperture, sampling and polarization limitations.

### AL454.14 — Model Fourier optics and spatial frequency

Represent optical fields and images in spatial-frequency terms; connect pupil/aperture transfer functions, point-spread function, optical transfer function and modulation transfer function. Preserve coherent/incoherent imaging distinction and sampling limits.

### AL454.15 — Model image formation and imaging systems

Trace object field/rays through lenses, apertures, stops, sensors and image planes. Represent magnification, field of view, depth of field, aberrations, distortion, vignetting and focus. Distinguish ideal paraxial model from actual calibrated instrument.

### AL454.16 — Model lenses, mirrors and optical assemblies

Represent surface geometry, curvature, thickness, refractive index, coating, decenter, tilt, spacing and mounting. Preserve tolerances and alignment uncertainty; detect when paraxial or thin-lens assumptions fail.

### AL454.17 — Analyze aberrations and image quality

Classify spherical, coma, astigmatism, field curvature, distortion, chromatic and higher-order aberrations. Connect wavefront error, spot/PSF, MTF and application-specific resolution; do not collapse image quality to one metric.

### AL454.18 — Model optical instruments and metrology

Represent microscope, telescope, interferometer, spectrometer, camera, profilometer and optical scanner as calibrated measurement chains. Preserve objective, aperture, illumination, reference artifacts, traceability, environmental conditions and uncertainty.

### AL454.19 — Model optical fibers and waveguides

Represent core/cladding or guiding structure, refractive-index profile, modes, numerical aperture, cutoff, dispersion, attenuation, coupling and bend loss. Distinguish single-mode/multimode and weak-guidance approximations; connect to AL-453 field boundary conditions.

### AL454.20 — Model lasers and coherent sources

Represent gain medium, resonator, threshold, mode structure, linewidth, coherence, beam quality, pulse duration, repetition rate and power. Distinguish laser output from ideal monochromatic plane wave; preserve source operating state and safety classification.

### AL454.21 — Model light-emitting diodes and broadband sources

Represent emission spectrum, angular distribution, temporal behavior, radiance, efficiency, temperature dependence and spatial incoherence. Preserve spectral changes with drive and thermal state; distinguish source output from collected detector signal.

### AL454.22 — Represent photons and quantized optical energy

Represent photon energy/frequency, number statistics, detection events and quantum state only at the level required by evidence and task. Distinguish classical field amplitude from photon number; do not equate every ray with one photon or infer a photon path from a detection event.

### AL454.23 — Model photodetection and sensor response

Represent responsivity, quantum efficiency, spectral sensitivity, dark current, noise, saturation, linearity, bandwidth, integration time and pixel geometry. Distinguish photon arrival statistics, detector output and digitized signal; preserve calibration and readout chain.

### AL454.24 — Model radiometry and photometry

Keep radiometric quantities (radiant power, irradiance, radiance, radiant exposure) distinct from photometric quantities weighted by human visual sensitivity (luminous flux, illuminance, luminance). Preserve spectral weighting, geometry, units and calibration traceability.

### AL454.25 — Model spectroscopy and spectral inference

Relate measured spectra to source, transmission, absorption, emission, scattering and detector response. Preserve wavelength calibration, resolution, line shape, background, path length and inversion ambiguity; distinguish spectral feature from unique chemical identification.

### AL454.26 — Model scattering and surface appearance

Represent specular, diffuse, volume and multiple scattering with wavelength, particle/surface scale, roughness, refractive index and collection geometry. Distinguish BRDF/BTDF-like angular distributions from a single reflectance scalar.

### AL454.27 — Model nonlinear optical interactions

Represent intensity-dependent refractive response, harmonic generation, parametric processes, saturation, multiphoton absorption and other nonlinear effects only with declared material, pulse, wavelength and intensity regimes. Do not extrapolate weak-field linear optics into nonlinear regimes.

### AL454.28 — Model optical interaction with matter

Connect reflection, refraction, absorption, emission, scattering, polarization and photochemical response to AL-451 composition, phase, microstructure, surface condition and temperature. Preserve competing mechanisms and sample provenance.

### AL454.29 — Model optical energy and thermal effects

Track incident, reflected, transmitted, absorbed, scattered and emitted optical energy with consistent boundaries. Link absorption/heating to AL-452 and material state changes to AL-451; do not double count optical power and thermal deposition.

### AL454.30 — Model color and human visual response

Distinguish spectral power distribution from tristimulus/color-space representation and perceived appearance. Preserve illuminant, observer function, adaptation, metamerism and display/print profile; color is not a unique material fingerprint.

### AL454.31 — Model optical sensing and machine vision

Represent illumination, optics, sensor, sampling, exposure, calibration, scene geometry and image processing as a full measurement chain. Separate physical scene state from image evidence and algorithmic interpretation; preserve occlusion and uncertainty for AL-114/115.

### AL454.32 — Validate optical models and measurement chains

Compare predicted ray paths, wavefronts, PSFs, spectra, polarization, power and detector outputs with calibrated measurements. Account for alignment, aperture, coherence, detector responsivity, sampling, environmental drift and model-form error.

### AL454.33 — Select optical model fidelity and numerical method

Select ray tracing, paraxial matrix, scalar diffraction, vector Maxwell solver, Fourier propagation, polarization calculus, radiative-transfer or photon-statistical models according to task and validity range. Preserve mesh/sampling, boundary assumptions, convergence and computational limits.

### AL454.34 — Explain optical phenomena and preserve derivation

Produce a traceable explanation from source spectrum and geometry through propagation model, interfaces, material response, phase/polarization, detector response and uncertainty. Distinguish observed, inferred, assumed, simulated and fitted quantities.

### AL454.35 — Revise optical knowledge and integrate with unified cognition

Maintain versioned optical conclusions and dependencies; contradictions trigger AL-443 revision and AL-413 governance. Integrate with AL-453 fields, AL-451 materials, AL-452 energy, AL-449 geometry/time and AL-423 canonical World Model without duplicate optical databases or autonomous self-modification.


### AL454.36 — Coordinate optical models with perception and scene reconstruction

Align optical predictions and measurements with AL-114/115 perception records and AL-449 scene geometry while preserving the distinction between scene state, image evidence, optical forward model and interpretation. Track occlusion, calibration, coordinate transforms, timestamps and uncertainty; do not overwrite canonical World Model state with an image-derived hypothesis.

## 12. Acceptance boundary

Structural completeness requires exactly 36 algorithms, 63 invariants, 10 read-only projections and 96 unique sequential scenarios in eight groups of twelve. All scenarios remain NOT_STARTED until actually executed. No optical accuracy, metrology traceability, laser safety, machine-vision accuracy or equipment certification is implied.
