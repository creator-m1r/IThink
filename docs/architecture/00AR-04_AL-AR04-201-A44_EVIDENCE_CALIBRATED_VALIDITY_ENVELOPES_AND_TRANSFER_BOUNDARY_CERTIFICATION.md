# AL-AR04-201-A44 — Evidence-Calibrated Validity Envelopes and Transfer-Boundary Certification

**Identifier:** AL-201-A44  
**Version:** 1.0  
**Status:** L1 — detailed architectural specification; implementation, executed experiments and independent validation are not claimed.  
**Owner:** AL-201.  
**Interfaces:** AL-199-A17 (ModelScopeContract applicability gate), AL-199-A21 (context-shift detection), AL-199-A36 (epistemic calibration), AL-140-22 (uncertainty propagation), AL-140-25 (model validation and discrepancy monitoring), AL-201-A17–A24 (regime maps, boundaries and counterexamples), AL-201-A28–A35 (holdout transfer and validity passports), AL-201-A43 (parameterized family correspondence), AL-204 (bifurcation and stability-boundary evidence), AL-166 (sampling and temporal uncertainty), AL-200 (next discriminating experiment selection).  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Audit finding and ownership boundary

The repository already contains ModelScopeContract and applicability checking in AL-199-A17; context-shift detection in AL-199-A21; uncertainty propagation and predictive validation in AL-140-22 and AL-140-25; regime, boundary and counterexample procedures in AL-201-A17–A24; holdout transfer and validity passports in AL-201-A28–A35; and bifurcation discovery in AL-204. A44 MUST NOT duplicate these algorithms or overwrite their source records.

The remaining gap is a common evidence-calibration protocol that composes those versioned outputs into a conservative, claim-specific transfer envelope. A passport can list a range without proving every point in that range. A bifurcation boundary does not by itself establish prediction error on either side. A small equation residual is not automatically a bound on prediction error. A statistical confidence interval, deterministic error bound, numerical residual and empirical holdout tolerance are different evidence types.

A44 owns the exact claim/use contract, evidence-class reconciliation, joint validity-space composition, supported/refuted/unknown region semantics, boundary uncertainty handling, target-transfer qualification and certificate lifecycle. It does not discover physical laws, recalculate bifurcations, recalibrate source models, certify machine safety or authorize physical actuation.

## 2. Claim- and use-dependent validity

A validity envelope is attached to a tuple:

`(claim, model_version, intended_use, target_quantity, error_metric, tolerance, horizon, evidence_set, domain)`.

The same model may be acceptable for qualitative regime classification but unacceptable for precision prediction; acceptable for short-horizon interpolation but unacceptable for long-horizon extrapolation; acceptable for offline analysis but unacceptable for safety-critical control.

Every certificate declares the exact claim, target quantity and units, intended use, error metric, aggregation rule, tolerance and its origin, prediction horizon, model and solver versions, operating context, domain coordinates, evidence class, uncertainty treatment and explicit exclusions. Without intended use, metric or tolerance, only an exploratory envelope may be produced; no use-qualified certificate may be issued.

## 3. Typed joint validity space

The validity space may include model parameters, initial states, trajectories, boundary conditions, controls, forcing, environment, material properties, geometry, scale, operating regime, discrete mode, temporal horizon, sampling profile, observation operator, context and task definition. Parameter dependencies, units, coordinate frames and constrained manifolds must be preserved.

A validity set may be disconnected, non-convex, lower-dimensional, open, closed, semi-open or stratified by regime. The system MUST NOT assume one smooth boundary or replace a constrained domain with an axis-aligned bounding box unless the replacement is proven conservative for the requested claim and the loss of geometry is recorded.

## 4. Evidence classes that must not be conflated

1. **Formal certificate:** theorem, proof or machine-checkable proof obligation discharged under explicit assumptions.
2. **Rigorous numerical bound:** mathematically justified bound including discretization and solver assumptions.
3. **Computer-assisted certificate:** validated computation with explicit interval/arithmetic and proof artifacts.
4. **Deterministic residual evidence:** residual or conservation discrepancy without a proven mapping to total prediction error.
5. **Statistical error estimate:** estimator with stated sampling model, calibration population and coverage interpretation.
6. **Empirical holdout evidence:** observed error on held-out data under a specified design.
7. **Independent replication:** independently produced evidence with dependency analysis.
8. **Mechanistic plausibility:** physical or mathematical assumptions supporting the model, not a substitute for predictive validation.
9. **Exploratory evidence:** simulations, fits or candidate boundaries not meeting stronger criteria.
10. **Absence of evidence:** unsearched, unobserved, missing or resource-limited regions.

These classes MUST NOT be collapsed into a common numeric score. Multiple records may be combined only through a declared aggregation method with valid assumptions. A residual is not automatically an error bound. A confidence interval for a mean is not a prediction interval for a future trajectory. A calibrated estimator is not a rigorous bound. Repeated samples from one shared model or dataset are not independent replications.

## 5. Envelope state semantics

The minimum representation separates:
- `SUPPORTED_IN_SCOPE`: the declared claim meets the required obligations over the stated subdomain and use;
- `REFUTED_IN_SCOPE`: a valid counterexample or criterion violation demonstrates failure within the stated subdomain;
- `UNKNOWN_OR_UNASSESSED`: evidence is insufficient, absent, stale, contradictory or incomplete.

Optional refinements include `CERTIFIED_EXACT`, `CERTIFIED_WITH_BOUND`, `SUPPORTED_EMPIRICALLY`, `SUPPORTED_CONDITIONALLY`, `APPROXIMATE_WITHIN_TOLERANCE`, `REFUTED_BY_COUNTEREXAMPLE`, `REGIME_MISMATCH`, `OUTSIDE_DECLARED_SCOPE`, `UNKNOWN_UNSEARCHED`, `UNKNOWN_RESOURCE_LIMIT`, `STALE_EVIDENCE` and `CONFLICTING_EVIDENCE`.

The complement of the supported set is not automatically refuted. Unsearched space remains unknown. A boundary between supported and unknown is not a proven physical or mathematical failure boundary.

## 6. Data contracts

### 6.1 ValidityClaimContract
- `claim_id`, immutable `claim_version`, claim type and formal statement;
- model references and immutable model versions;
- intended use, target quantity, prediction horizon;
- error metric, aggregation rule and acceptance tolerance;
- typed validity coordinates, units and dependencies;
- required evidence classes and minimum holdout design;
- assumptions, known failure modes and exclusions;
- risk class, decision and review policies;
- provenance and creation/version metadata.

### 6.2 ValidityEvidenceRecord
- evidence ID/version/class and producing algorithm;
- source record reference and immutable source version;
- model, solver, dataset, transformation and metric versions;
- tested domain subset and coverage mask;
- result values, residuals, bounds, intervals or labels;
- uncertainty components and calibration statement;
- dependence group and shared-source identifiers;
- assumptions, exclusions and limitations;
- reproducibility inputs, seed, resource usage and completion state;
- reviewer state and supersession link.

### 6.3 ValidityCellAssessment
- cell ID and validity-space region definition/topology;
- region relation: interior, boundary, overlap, disconnected component or unknown;
- evidence references and evidence-class coverage;
- predicted error/property assessment where available;
- uncertainty set/interval/distribution and interpretation;
- regime and mechanism labels with source versions;
- classification and reasons;
- unresolved dimensions, missing coverage and refinement priority.

### 6.4 ValidityEnvelopeCertificate
- certificate ID/version/status and exact claim/use tuple;
- source model, AL-199 ModelScopeContract and AL-140 validation references;
- AL-201 passport and AL-204 boundary references where relevant;
- supported inner set, refuted set and unknown set;
- boundary representation, uncertainty band and topology;
- evidence ledger and dependence graph;
- metric, tolerance and uncertainty semantics;
- certificate status by region;
- expiry conditions, invalidation triggers and exclusions;
- counterexamples, search frontier and reproducibility manifest;
- human review, authorization and supersession chain.

## 7. Procedures

### AL-201-A44-01 — Formalize the validity claim and intended use
1. Read immutable claim, model and intended-use references.
2. Require an explicit target quantity/property, metric, tolerance and aggregation rule.
3. Record horizon, operating context and decision consequence.
4. Separate qualitative, quantitative, ranking, classification, control and transfer use.
5. Classify the requested claim as exact, bounded, statistical, empirical or exploratory.
6. Reject ambiguous claims that combine different targets under one tolerance.
7. If required fields are missing, return `VALIDITY_CLAIM_UNDERSPECIFIED`; exploratory analysis may continue only with a non-certifying label.

### AL-201-A44-02 — Construct the typed joint validity space
1. Import model parameter and state domains.
2. Import AL-199 target context and observation scope.
3. Import AL-140 physical conditions, initial/boundary conditions and assumptions.
4. Import AL-166 sampling/time semantics for temporal claims.
5. Add external inputs, forcing, geometry, material, regime and task coordinates where relevant.
6. Preserve units, frames, dependencies and constrained manifolds.
7. Identify variables not observed or not identifiable.
8. Represent disconnected components and regime-stratified regions explicitly.
9. Do not silently drop unavailable coordinates; return `VALIDITY_SPACE_INCOMPLETE` when a required coordinate is unknown.

### AL-201-A44-03 — Reconcile and type evidence
1. Retrieve immutable AL-140 validation and uncertainty records.
2. Retrieve AL-199 scope and context-shift records.
3. Retrieve AL-201 invariant, transfer, sensitivity and counterexample records.
4. Retrieve AL-204 bifurcation/stability records only where relevant.
5. Verify exact model and transformation versions.
6. Classify each record using the evidence classes in Section 4.
7. Build a dependency graph for shared datasets, solvers, code, calibration, assumptions and generators.
8. Mark dependence where independence is not established.
9. Exclude stale evidence from current certification while preserving it historically.
10. Return `EVIDENCE_PROVENANCE_INCOMPLETE` if critical origin/version information is missing.

### AL-201-A44-04 — Separate error and uncertainty components
1. Separate measurement, parameter, initial-state, boundary-condition, numerical, discretization, model-form, context and observation-operator contributions where identifiable.
2. Preserve epistemic and aleatoric uncertainty separately when the method supports the distinction.
3. Separate deterministic numerical residuals from predictive error.
4. Determine whether each estimator is a proved bound, calibrated statistical estimate, empirical tolerance or exploratory indicator.
5. Record assumptions for uncertainty aggregation.
6. Avoid double-counting correlated components and do not assume independence without evidence.
7. Propagate uncertainty only through a justified method.
8. Preserve unquantified components as unknown, not zero.
9. Return `UNCERTAINTY_AGGREGATION_UNJUSTIFIED` if the combined quantity lacks a defensible interpretation.

### AL-201-A44-05 — Build conservative supported and refuted regions
1. Partition the declared validity space using existing model, regime and evidence boundaries.
2. Construct an inner supported region only where all obligations for the claim/use are met.
3. Construct a refuted region only where a counterexample, formal violation or valid acceptance-criterion failure demonstrates failure.
4. Keep gaps, untested and resource-limited regions unknown.
5. Use outer enclosures only when conservatism is mathematically/methodologically justified.
6. Preserve holes and disconnected supported components.
7. Do not infer support between passing samples without a suitable continuity, monotonicity, Lipschitz, interval or other argument.
8. Do not infer refutation from distance to training data alone.
9. Record the construction method and evidence for every cell.
10. Return `ENVELOPE_TOPOLOGY_UNRESOLVED` when the region cannot be represented safely at current resolution.

### AL-201-A44-06 — Quantify boundary uncertainty
1. Import AL-204 boundary uncertainty when the validity boundary is regime-related.
2. Import AL-140 residual/predictive uncertainty when it is error-related.
3. Import AL-199 context-shift information when it is context-related.
4. Keep bifurcation, model-error, context-shift, data-coverage and operational boundaries distinct.
5. Estimate a boundary uncertainty band only with a method appropriate to its evidence class.
6. Preserve intervals, sets or posterior distributions with their interpretation.
7. Detect intersecting, overlapping or terminating boundaries.
8. Mark unresolved boundary ordering explicitly.
9. Do not claim a unique smooth hypersurface when evidence supports only coarse or disconnected regions.
10. Return `BOUNDARY_EVIDENCE_INSUFFICIENT` when uncertainty semantics are not defensible.

### AL-201-A44-07 — Verify transfer under target conditions
1. Load source envelope and proposed world/model transformation.
2. Map target conditions into source validity coordinates only through a versioned, semantically justified mapping.
3. Check preservation of the claim's required structure and units.
4. Determine whether the target lies inside supported, boundary-uncertain, refuted or unknown regions.
5. If AL-201-A43 is used, check relation class, parameter coverage and unresolved strata.
6. Do not treat AL-201-A41 dimensionless similarity as an error certificate.
7. Do not treat AL-201-A42 mathematical conjugacy as empirical validity in a new physical domain.
8. Require target-domain evidence when transfer assumptions cannot bound target error.
9. Return `TRANSFER_OUTSIDE_CERTIFIED_ENVELOPE`, `TRANSFER_BOUNDARY_AMBIGUOUS` or `TRANSFER_MAPPING_UNJUSTIFIED` as appropriate.

### AL-201-A44-08 — Detect boundary crossing and invalidation
1. Compare new operating conditions and observations with the active certificate.
2. Detect entry into refuted, unknown or boundary-uncertainty regions.
3. Detect model, solver, sensor, calibration, parameter or transformation version changes.
4. Detect new AL-204 bifurcation/regime records.
5. Detect predictive discrepancy or uncertainty growth beyond certificate limits.
6. Distinguish temporary measurement anomalies from persistent scope changes.
7. Set status to `ACTIVE`, `REVIEW_REQUIRED`, `SUSPENDED`, `EXPIRED` or `SUPERSEDED`.
8. Preserve the original certificate and append a reasoned status event.
9. Require revalidation after material changes.
10. Never silently widen a certified envelope from new observations.

### AL-201-A44-09 — Select the next discriminating measurement or simulation
1. Enumerate unresolved boundary cells and competing explanations.
2. Ask AL-200 to rank tests by information gain, discrimination, cost, risk, feasibility and resources.
3. Prefer tests distinguishing boundary hypotheses over redundant sampling in supported regions.
4. Consider measurement resolution, temporal sampling, sensor range and aliasing.
5. Use adaptive refinement only when the estimator/continuation method supports it.
6. Keep simulation-only evidence separate from physical observation.
7. Record information-gain assumptions.
8. If no safe/informative test exists, retain UNKNOWN and abstain.
9. Do not perform physical actuation without a separately approved protocol.

### AL-201-A44-10 — Issue a use-qualified validity certificate
1. Verify completeness of claim, model, intended use, tolerance and coordinates.
2. Verify evidence provenance, versions and dependence graph.
3. Verify that every supported region meets required evidence obligations.
4. Verify that unknown and refuted regions are explicit.
5. Verify boundary uncertainty and incomplete coverage are visible.
6. Attach assumptions and failure modes.
7. Select the strongest justified status without upgrading evidence.
8. Require independent review for high-consequence use and formal/riguorous claims.
9. Register expiry and invalidation triggers.
10. Issue an immutable certificate; do not modify the source model or promote a general law automatically.

### AL-201-A44-11 — Explain the boundary and its epistemic meaning
1. Explain which claim is supported and for which use.
2. Identify validity coordinates.
3. Distinguish observed, computed, formally bounded, statistically estimated and unknown regions.
4. Show nearest known failures without implying they form a complete boundary.
5. Distinguish mathematical, empirical, operational and coverage boundaries.
6. Identify assumptions most responsible for the boundary.
7. Explain why extrapolation is refused, conditional or exploratory.
8. Suggest the next measurement/simulation that could reduce material uncertainty.
9. Store a machine-readable explanation linked to the evidence ledger.

### AL-201-A44-12 — Version, expire and govern the envelope
1. Store certificate, source evidence versions and reproducibility manifest.
2. Set invalidation triggers for model, solver, data, calibration, transformation, context and criterion changes.
3. Define periodic review only when justified by use/environment.
4. Preserve prior certificates and their exact scopes.
5. Recompute only affected regions when dependency analysis justifies it.
6. Require reviewer approval before reuse as a transfer constraint.
7. Require human approval for persistent knowledge promotion.
8. Do not autonomously change safety policy, production runtime, model authority or physical controls.

## 8. Invariants and prohibitions

- **INV-201-A44-01:** validity is specific to claim, model version, intended use, metric, tolerance and horizon.
- **INV-201-A44-02:** AL-199 owns ModelScopeContract and scope checking; A44 consumes and qualifies evidence.
- **INV-201-A44-03:** AL-140 owns physical uncertainty propagation and model validation; A44 does not overwrite source records.
- **INV-201-A44-04:** AL-204 owns bifurcation/stability-boundary discovery; A44 consumes versioned evidence.
- **INV-201-A44-05:** formal bounds, statistical estimates, empirical holdout results, residuals and exploratory simulations remain distinct.
- **INV-201-A44-06:** a residual is not a prediction-error bound without a justified relation.
- **INV-201-A44-07:** unknown/unsearched space is not refuted.
- **INV-201-A44-08:** finite passing samples do not certify the region between them without a justified argument.
- **INV-201-A44-09:** distance from training data alone does not prove invalidity or error magnitude.
- **INV-201-A44-10:** disconnected validity regions and internal holes are preserved.
- **INV-201-A44-11:** boundary uncertainty is represented as an interval/set/band with explicit semantics.
- **INV-201-A44-12:** bifurcation, model-error, context-shift and operational boundaries are not interchangeable.
- **INV-201-A44-13:** shared evidence dependencies are not independent replications.
- **INV-201-A44-14:** transfer through an unverified mapping is prohibited.
- **INV-201-A44-15:** material model/data/calibration/context/use changes can invalidate a certificate.
- **INV-201-A44-16:** no automatic widening, persistent promotion, actuation or safety authorization.
- **INV-201-A44-17:** resource exhaustion produces partial/unknown coverage, never a global conclusion.

## 9. Error conditions and recovery

- `VALIDITY_CLAIM_UNDERSPECIFIED`: claim/target/metric/tolerance/use missing; narrow the claim or mark exploratory.
- `VALIDITY_SPACE_INCOMPLETE`: required coordinates absent; obtain conditions or preserve them as unknown.
- `EVIDENCE_PROVENANCE_INCOMPLETE`: source/version/dependencies missing; exclude from certification but retain historically.
- `UNCERTAINTY_AGGREGATION_UNJUSTIFIED`: aggregation assumptions invalid; preserve components separately.
- `ENVELOPE_TOPOLOGY_UNRESOLVED`: region geometry unsafe to represent; subdivide or retain conservative unknown enclosure.
- `BOUNDARY_EVIDENCE_INSUFFICIENT`: boundary uncertainty unsupported; request relevant AL-204/AL-140/AL-199 refinement.
- `TRANSFER_OUTSIDE_CERTIFIED_ENVELOPE`: target outside supported region; abstain or collect target evidence.
- `TRANSFER_BOUNDARY_AMBIGUOUS`: target intersects uncertainty band; do not certify.
- `TRANSFER_MAPPING_UNJUSTIFIED`: target-to-source mapping lacks justification; reject mapping or validate target domain.
- `CERTIFICATE_STALE`: material dependency changed; suspend and revalidate affected regions.
- `EVIDENCE_DEPENDENCE_UNRESOLVED`: independence unknown; mark dependence and downgrade evidence strength.
- `VALIDITY_REFINEMENT_BUDGET_EXCEEDED`: budget reached; persist frontier and mark remaining cells unknown.

## 10. Acceptance scenarios

1. A reduced model has a rigorous error bound on a parameter subdomain; only that subdomain receives the bounded certificate.
2. A small equation residual without a theorem/estimator linking it to prediction error does not create an error-bound certificate.
3. Holdout evidence supports tolerance in one regime but not another.
4. A parameter region is split by a bifurcation; each side retains its own validity evidence.
5. A target intersects a boundary uncertainty band and becomes `TRANSFER_BOUNDARY_AMBIGUOUS`.
6. A target outside sampled regions remains UNKNOWN, not REFUTED.
7. A valid counterexample refutes only the affected cell, preserving unrelated disconnected supported regions.
8. A bounding box would include unsupported parameter combinations; the constrained manifold is preserved.
9. Two datasets sharing source measurements are not counted as independent replications.
10. A sensor calibration change invalidates certificates depending on that calibration.
11. A solver change triggers revalidation of numerical-error evidence.
12. A changed constitutive law suspends dependent certificates.
13. A short horizon is supported but a long horizon is not.
14. Qualitative regime classification and precision prediction receive different use-qualified results.
15. AL-199 context shift moves certificate to REVIEW_REQUIRED or SUSPENDED.
16. AL-204 reports a candidate bifurcation with wide uncertainty; A44 does not make it a sharp boundary.
17. AL-201-A43 finds mathematical family correspondence but no empirical evidence exists in the target physical domain.
18. A statistical interval is not mislabeled as a rigorous deterministic bound.
19. Adaptive refinement exhausts its budget and leaves unresolved cells unknown.
20. A superseded certificate remains historically reproducible.
21. Two disjoint regions pass with a hole between them; the hole remains unknown.
22. A non-smooth/stratified boundary is not forced into one smooth hypersurface.
23. A critical unobserved input prevents a complete certificate.
24. Reviewer rejection leaves certificate pending and not promoted.

## 11. CPU-first implementation sequence

M0 typed claim/intended-use contract; M1 immutable evidence references and dependency graph; M2 evidence-class registry; M3 constrained validity-space representation; M4 supported/refuted/unknown cell classification; M5 source evidence adapters for AL-199/140/201/204; M6 boundary uncertainty and disconnected regions; M7 transfer mapping and invalidation; M8 deterministic adaptive refinement with resumable frontier; M9 human review and reproducibility; M10 integration tests with AL-201-A41/A42/A43 and AL-199-A17.

A basic implementation can use typed records, interval arithmetic for supported numeric classes, deterministic grids and graph-based provenance. Validated numerics and statistical estimators are adapters, not mandatory dependencies. GPU acceleration is not required. If a rigorous method is not implemented, the system must say so and must not silently substitute a heuristic.

## 12. Scientific basis and evidence boundaries

1. Homescu, C., Petzold, L. R., & Serban, R. (2007). “Error Estimation for Reduced-Order Models of Dynamical Systems.” *SIAM Review*, 49(2), 277–299. DOI: https://doi.org/10.1137/070684392. Demonstrates error estimates and bounds for a specific POD reduced-model setting, including regions of validity; not a universal estimator for arbitrary models.
2. Feng, L., Chellappa, S., & Benner, P. (2024). “A posteriori error estimation for model order reduction of parametric systems.” *Advanced Modeling and Simulation in Engineering Sciences*, 11, 5. DOI: https://doi.org/10.1186/s40323-024-00260-8. Reviews rigorous a posteriori bounds and faster estimators for specific parametric reduced-order settings, and distinguishes rigorous bounds from non-rigorous estimators.
3. Riedmaier, S., Danquah, B., Schick, B., et al. (2021). “Unified Framework and Survey for Model Verification, Validation and Uncertainty Quantification.” *Archives of Computational Methods in Engineering*, 28, 2655–2688. DOI: https://doi.org/10.1007/s11831-020-09473-7. Reviews uncertainty aggregation from calibration/validation to untested conditions and identifies extrapolation as a major challenge.
4. Adamson, M. W., & Morozov, A. Yu. (2014). “Bifurcation analysis of models with uncertain function specification: how should we proceed?” *Bulletin of Mathematical Biology*, 76, 1218–1240. DOI: https://doi.org/10.1007/s11538-014-9951-9. Addresses uncertainty in model-function specification, not merely parameter uncertainty.
5. Uecker, H. (2022). “Continuation and Bifurcation in Nonlinear PDEs – Algorithms, Applications, and Experiments.” *Jahresbericht der Deutschen Mathematiker-Vereinigung*, 124, 43–80. DOI: https://doi.org/10.1365/s13291-021-00241-5. Reviews numerical continuation and bifurcation methods, their assumptions, branches and computational challenges.

These sources support the distinctions and selected methods. They do not prove that IThink implements A44, that every model class admits computable validity certificates, or that finite experiments establish a universal boundary.

**Current maturity:** L1 specification only. No implementation, benchmark execution, empirical validation, independent replication or safety authorization is claimed.