# AL-AR04-262 — Scientific Assessment Adapter Registry and Evidence-to-Algorithm Integration

**Identifier:** AL-AR04-262  
**Component family:** AL-261 scientific assessment integration  
**Implementation maturity:** L1 — versioned adapter contracts, immutable registry and fail-closed delegation provider authored; concrete domain adapters and end-to-end scientific assessment NOT IMPLEMENTED / NOT VERIFIED.  
**Implementation files:**
- `AGI_php/src/ScientificAssessmentAlgorithmAdapter.php`
- `AGI_php/src/ScientificAssessmentAdapterRegistry.php`
- `AGI_php/src/AlgorithmBackedScientificClaimAssessmentProvider.php`
- `AGI_php/tests/al262_scientific_assessment_adapter_registry.php`

**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Objective

AL-262 defines a controlled integration boundary between AL-261's ten assessment dimensions and existing IThink scientific, causal, evidence, provenance, replication and knowledge-analysis algorithms.

The goal is not to create a second scientific inference engine. The goal is to make the existing algorithms composable through explicit, version-pinned, inspectable adapters while retaining:
- algorithm ownership and responsibility boundaries;
- source and evidence provenance;
- exact evidence identity/version references;
- uncertainty, assumptions, negative results and limitations;
- distinctions between observation, interpretation, derivation and hypothesis;
- fail-closed behavior when a required algorithm or input is absent.

AL-262 is a registry and adapter contract, not a claim that all named algorithms are implemented. An algorithm may exist only as an L1 architecture document. Such a document is not an executable adapter and cannot return PASS.

## 2. Research basis

The National Academies defines computational reproducibility around the same input data, computational steps, methods, code and analysis conditions, and distinguishes it from replication using new data. Its Recommendation 4-1 calls for complete input data, methods, computational steps, parameters and computing-environment details. https://www.nationalacademies.org/read/25303/chapter/4

The National Academies also describes workflow systems as a means to link results to the computational processes that produced them, while warning that provenance capture does not solve all interoperability, dependency and environment problems. https://www.nationalacademies.org/read/25303/chapter/9

The later report on automated research workflows highlights provenance capture, validation and workflow transparency while noting limitations in interoperability and reproducibility. https://www.nationalacademies.org/read/26532/chapter/6

These findings motivate explicit task inputs, outputs, dependency versions, provenance references and environment capture. They do not establish that the current AL-262 implementation meets those scientific standards.

## 3. Repository audit: actual implementation versus specification

The following distinction is normative and must be preserved in every integration report.

| Existing component | Repository evidence | Integration status in AL-262 |
|---|---|---|
| AL-030 provenance projection | `Al030ProvenanceProjection::project()` and lineage graph types exist | Runtime candidate; projection is not signature, producer-authorization or trust verification |
| AL-031 causal reasoning | Detailed architecture specification exists | Specification-only unless an independently verified runtime implementation is located |
| AL-037 cross-study synthesis | Detailed architecture specification exists | Specification-only; no concrete PHP adapter may claim execution |
| AL-053 evidence/measurement/causal/replication assessment | Detailed architecture specification exists | Specification-only until executable APIs and validated tests are identified |
| AL-054 evidence synthesis and contradiction resolution | Detailed architecture specification exists | Specification-only until executable APIs and validated tests are identified |
| AL-070 decision-grade evidence validation | Detailed architecture specification exists | Specification-only until executable APIs and validated tests are identified |
| AL-123 robust active experiment selection | Detailed architecture specification exists | Correct role: select discriminating next observations/experiments under model uncertainty; it is not the generic claim-operationalization engine |
| AL-138 EvidenceRecord | Typed record class exists | Runtime data structure; it does not itself authenticate or assess evidence |
| AL-181 protocol auditor | Runtime class exists | Candidate protocol-audit integration; must inspect exact public API and test coverage before adapter implementation |
| AL-182 ExperimentEventLedger | Runtime event ledger exists | Event provenance only; not a scientific synthesis engine |
| AL-186 ReproducibilityEvidenceVerifier / AL-260 | Runtime components exist on prerequisite branches | Computational reproduction evidence only, not independent new-data replication or scientific truth |
| AL-231 CompetingHypothesisMatrixAnalyzer | Runtime analyzer exists | Runtime candidate; it consumes reviewer-coded relations and does not interpret source content or select a winner |
| AL-239 independent replication synthesis | Detailed architecture specification exists | Specification-only until executable APIs and validated tests are identified |
| EvidenceGroundedInferenceEngine | Runtime deterministic rule engine exists | Runtime candidate for explicitly formalized, evidence-grounded propositional derivations; not a statistical or causal estimator |
| AL-131 discrepancy hypothesis synthesis | Runtime code exists but includes heuristic and mutable placeholder behavior | Not approved for scientific PASS; requires separate audit and remediation before production adapter |

A class existing in the repository does not establish that its algorithm is empirically validated. A specification existing in the repository does not establish an executable implementation. A passing unit test would establish only the tested software behavior, not scientific validity of an assessed claim.

## 4. Corrected responsibility mapping

AL-261's previous architecture draft described AL-123 too broadly as a causal question/estimand compiler. That description is corrected here: AL-123 is primarily a robust active experiment-selection and model-misspecification governance specification.

The correct responsibility boundaries are:

- AL-261 owns the claim envelope, required assessment dimensions, evidence-reference gate and bounded assessment verdict.
- AL-031 owns causal reasoning, causal hypothesis formation, testing and counterfactual evaluation at specification level.
- AL-037 owns cross-experiment and cross-study evidence synthesis and scientific claim validation at specification level.
- AL-053 owns primary evidence evaluation, experimental result validation, measurement, causal inference and replication-readiness assessment at specification level.
- AL-054 owns synthesis, contradiction resolution, confidence calibration and knowledge-promotion gate at specification level.
- AL-070 owns decision-grade evidence boundaries and validation at specification level.
- AL-123 owns robust selection of the next discriminating observation/experiment under uncertainty and possible model misspecification.
- AL-231 owns deterministic structuring of reviewer-coded competing-hypothesis evidence relations; it does not read or interpret source documents.
- AL-239 owns independent replication evidence synthesis and claim validation at specification level.
- AL-030 projection, AL-138 records, AL-182 event history and AL-186/260 reproduction records retain their existing narrow data/provenance responsibilities.
- AL-050 remains the knowledge lifecycle/promotion authority. AL-261/262 must not promote knowledge.

## 5. Adapter contract

Each concrete adapter implements `ScientificAssessmentAlgorithmAdapter`:
- `algorithmId()`: stable identifier of the delegated existing algorithm;
- `algorithmVersion()`: exact algorithm version;
- `requiredContextKeys()`: explicit list of required structured input keys;
- `assess(claim, context)`: delegate to the existing implementation without replacing it with a generic score.

The adapter returns a structured dimension result containing:
- status: PASS, CONCERN, FAIL, INDETERMINATE or NOT_APPLICABLE;
- findings;
- exact evidence references in `evidence_id@version` form;
- assumptions;
- limitations.

The AL-262 provider attaches provider identity/version from the registered adapter. If an adapter supplies a conflicting identity, it is rejected as INDETERMINATE. If required context is absent, the adapter is not called and the result is INDETERMINATE. If the adapter throws, returns a malformed shape or uses an unknown status, the result is INDETERMINATE.

The provider never creates evidence references, changes a FAIL to PASS, converts unknown into absence, or fabricates a default scientific result.

## 6. Registry contract

The registry binds AL-261 dimensions to adapter instances. A missing dimension is explicit and enumerable through `missingDimensions()`. The registry manifest records the exact algorithm ID, version and required context keys for every registered dimension.

Multiple dimensions may legitimately map to the same algorithm when that algorithm owns multiple responsibilities. The registry must not force artificial one-to-one mappings. Conversely, one adapter must not be assigned to an unrelated dimension merely to fill a missing slot.

The registry is immutable after construction in this L1 implementation. Adapter changes require constructing a new registry version and recording the changed manifest. No runtime self-registration, hot swapping, dynamic code loading or silent adapter replacement is permitted.

## 7. Required execution envelope

A future full adapter execution must receive a versioned immutable envelope containing:

1. assessment ID and version;
2. claim ID, version, type, scope, operational definitions, predictions and falsifiers;
3. AL-261 report ID/digest and external attestation reference;
4. assessment mode (EXPLORATORY, CONFIRMATORY or RETROSPECTIVE);
5. confirmatory preregistration digest and external witness when applicable;
6. exact evidence IDs and versions;
7. provenance references and source-independence groups;
8. source observation and artifact references;
9. data transformations and derivation chain;
10. algorithm registry manifest and adapter versions;
11. required input availability map;
12. environment and dependency manifest where computation is involved;
13. uncertainty and missingness records;
14. task dependency graph and execution order;
15. result package with provider findings, evidence references, assumptions and limitations;
16. canonical output digest and event reference.

The envelope is a proposed integration contract. It is not yet a new persistent database schema or a second event ledger. AL-182 remains the event history; AL-138 remains the evidence record; AL-030/130 lineage remains the provenance layer.

## 8. Task dependency semantics

A future orchestration plan must distinguish:
- prerequisite data validation;
- independent evidence/provenance verification;
- algorithm invocation;
- result normalization;
- cross-dimension consistency review;
- final AL-261 verdict reduction.

A downstream task is blocked if a required upstream task is missing, invalid or INDETERMINATE. A task may run in parallel only when its input snapshot is immutable and it has no dependency on another task's output. No adapter may mutate the claim, evidence package, AL-182 ledger, AL-138 evidence records or AL-050 knowledge state.

The AL-262 registry itself does not execute tasks or schedule experiments. Active experiment selection remains a separately authorized AL-123 responsibility.

## 9. Forty procedures

1. **AL262.01 Repository capability audit:** inspect implementation, specification and test evidence separately.
2. **AL262.02 Algorithm ownership resolution:** identify the canonical component for each responsibility.
3. **AL262.03 Runtime/specification classification:** mark each candidate executable, specification-only, experimental or deprecated.
4. **AL262.04 Dimension inventory:** load the exact ten AL-261 dimension identifiers.
5. **AL262.05 Adapter identity validation:** require stable algorithm ID and non-empty version.
6. **AL262.06 Required-input declaration:** require every adapter to declare context keys.
7. **AL262.07 Explicit dimension binding:** bind adapters only to dimensions they actually own.
8. **AL262.08 Missing-binding report:** enumerate every dimension without an adapter.
9. **AL262.09 Registry manifest generation:** produce deterministic dimension-to-algorithm/version metadata.
10. **AL262.10 Registry immutability:** require a new registry instance/version for binding changes.
11. **AL262.11 Input-presence validation:** do not call an adapter with missing required context.
12. **AL262.12 Claim snapshot pinning:** pass the exact claim version without mutation.
13. **AL262.13 Evidence snapshot pinning:** pass exact evidence ID/version pairs.
14. **AL262.14 Provenance handoff:** pass AL-030/130 provenance references without treating projection as authentication.
15. **AL262.15 Event-history handoff:** pass AL-182 references without writing a parallel event log.
16. **AL262.16 Computational reproduction handoff:** pass AL-260 as same-input reproduction context only.
17. **AL262.17 Measurement adapter boundary:** require instrument, calibration, measurand and uncertainty evidence where applicable.
18. **AL262.18 Sampling adapter boundary:** require population, frame, selection and missingness evidence where applicable.
19. **AL262.19 Statistical adapter boundary:** require model, estimand, assumptions and uncertainty evidence where applicable.
20. **AL262.20 Causal adapter boundary:** require causal estimand, identification assumptions and sensitivity evidence for causal claims.
21. **AL262.21 Competing-hypothesis adapter boundary:** require reviewer-coded relations and preserve coding disagreement.
22. **AL262.22 Cross-study adapter boundary:** preserve study-level source-dependence and overlap information.
23. **AL262.23 Replication adapter boundary:** distinguish same-data replay from new-data independent replication.
24. **AL262.24 Applicability adapter boundary:** preserve validated domain and transfer limitations.
25. **AL262.25 Adapter invocation:** call only the exact registered adapter for the requested dimension.
26. **AL262.26 Exception conversion:** convert adapter exceptions to INDETERMINATE with identity and error class.
27. **AL262.27 Identity consistency:** reject returned provider identity that conflicts with registry identity.
28. **AL262.28 Result schema validation:** require valid status and list-shaped findings, refs, assumptions and limitations.
29. **AL262.29 Negative-result preservation:** preserve FAIL and CONCERN without reinterpretation.
30. **AL262.30 Evidence-reference preservation:** do not rewrite or synthesize adapter evidence references.
31. **AL262.31 AL-261 evidence gate:** allow AL-261 to verify exact evidence references and VERIFIED status.
32. **AL262.32 Dependency blocking:** do not execute downstream tasks after failed required prerequisites.
33. **AL262.33 Parallelism control:** allow parallel tasks only on immutable independent input snapshots.
34. **AL262.34 Result provenance:** bind output to adapter identity/version and input manifest digest.
35. **AL262.35 Deterministic manifest serialization:** canonicalize and hash the registry manifest.
36. **AL262.36 Cross-dimension consistency:** retain contradictions between dimension results; do not average them away.
37. **AL262.37 Missing capability reporting:** distinguish absent implementation from negative scientific evidence.
38. **AL262.38 Human review handoff:** route unresolved high-impact or contested assessments to the existing governance path.
39. **AL262.39 No experiment execution:** do not trigger physical, remote or computational experiments from assessment adapters.
40. **AL262.40 No knowledge promotion:** provide bounded assessment output to AL-050 governance without mutating persistent knowledge.

## 10. Forty invariants

- **INV262-01** Existing algorithm ownership is not duplicated.
- **INV262-02** A specification-only algorithm is never represented as executable.
- **INV262-03** A runtime class is not assumed scientifically validated by existence alone.
- **INV262-04** Every registered adapter has a stable algorithm ID.
- **INV262-05** Every registered adapter has an explicit version.
- **INV262-06** Every adapter declares required context keys.
- **INV262-07** Every adapter is explicitly bound to a supported AL-261 dimension.
- **INV262-08** Missing dimensions remain visible.
- **INV262-09** No generic fallback adapter is allowed.
- **INV262-10** Registry changes require a new manifest/version.
- **INV262-11** No hot-swapping or self-registration occurs.
- **INV262-12** Missing required input blocks adapter invocation.
- **INV262-13** Claim inputs remain immutable.
- **INV262-14** Evidence IDs and versions remain exact.
- **INV262-15** Provenance projection is not signature authentication.
- **INV262-16** AL-182 remains the canonical experiment event history.
- **INV262-17** AL-138 remains the canonical evidence-record structure.
- **INV262-18** AL-260 reproduction is not independent replication.
- **INV262-19** Adapter identity is assigned by the registry, not caller text.
- **INV262-20** Conflicting adapter identity is rejected.
- **INV262-21** Adapter exceptions never become PASS.
- **INV262-22** Malformed adapter results never become PASS.
- **INV262-23** Unknown result statuses become INDETERMINATE.
- **INV262-24** Negative findings are preserved.
- **INV262-25** Evidence references are not invented or rewritten.
- **INV262-26** AL-261 independently checks referenced evidence status.
- **INV262-27** Missing implementation is not negative scientific evidence.
- **INV262-28** Missing implementation is not a successful assessment.
- **INV262-29** Causal inference cannot be replaced by association.
- **INV262-30** Measurement precision cannot replace construct validity.
- **INV262-31** Source count cannot replace source-independence analysis.
- **INV262-32** Same-data replay cannot be counted as new-data replication.
- **INV262-33** Cross-dimension disagreement is retained.
- **INV262-34** No opaque average can conceal a failed critical dimension.
- **INV262-35** Parallel tasks require immutable independent inputs.
- **INV262-36** Downstream tasks are blocked by failed prerequisites.
- **INV262-37** Every result is traceable to adapter and input versions.
- **INV262-38** Assessment adapters do not execute experiments.
- **INV262-39** Assessment adapters do not authorize actions.
- **INV262-40** Assessment adapters do not promote knowledge.

## 11. Forty validation scenarios

1. **T262-01** Empty registry reports all ten dimensions missing.
2. **T262-02** One registered dimension resolves to its exact adapter.
3. **T262-03** Unknown dimension binding is rejected.
4. **T262-04** Non-interface object is rejected as adapter.
5. **T262-05** Empty algorithm ID is rejected.
6. **T262-06** Empty algorithm version is rejected.
7. **T262-07** Empty required context key is rejected.
8. **T262-08** Associative required-context map is rejected.
9. **T262-09** Registry manifest is deterministically ordered.
10. **T262-10** Shared algorithm identity across two valid dimensions is allowed.
11. **T262-11** Missing dimension returns INDETERMINATE.
12. **T262-12** Missing required context returns INDETERMINATE without adapter invocation.
13. **T262-13** Present required context invokes exact adapter.
14. **T262-14** Adapter PASS is passed through without score transformation.
15. **T262-15** Adapter FAIL is preserved.
16. **T262-16** Adapter CONCERN is preserved.
17. **T262-17** Adapter INDETERMINATE is preserved.
18. **T262-18** Adapter exception becomes INDETERMINATE.
19. **T262-19** Non-array adapter output becomes INDETERMINATE.
20. **T262-20** Unsupported status becomes INDETERMINATE.
21. **T262-21** Missing findings list becomes INDETERMINATE.
22. **T262-22** Malformed evidence_refs list becomes INDETERMINATE.
23. **T262-23** Conflicting provider ID becomes INDETERMINATE.
24. **T262-24** Conflicting provider version becomes INDETERMINATE.
25. **T262-25** Exact evidence references remain unchanged.
26. **T262-26** Findings, assumptions and limitations remain unchanged.
27. **T262-27** Unregistered AL-037 specification is not exposed as executable.
28. **T262-28** Unregistered AL-053 specification is not exposed as executable.
29. **T262-29** AL-123 is mapped only to active experiment selection responsibility.
30. **T262-30** AL-231 adapter requires reviewer-coded relation input.
31. **T262-31** AL-030 projected graph with unresolved nodes remains partial.
32. **T262-32** AL-030 projection is not accepted as authenticated provenance.
33. **T262-33** AL-182 remains sole experiment event history.
34. **T262-34** AL-260 report remains computational reproduction context only.
35. **T262-35** Missing implementation is reported as capability gap, not scientific FAIL.
36. **T262-36** A failed prerequisite blocks dependent task execution.
37. **T262-37** Parallel task plan rejects mutable shared inputs.
38. **T262-38** Cross-dimension contradiction remains explicit in aggregate output.
39. **T262-39** Adapter output cannot authorize or execute an experiment.
40. **T262-40** Adapter output cannot promote or mutate persistent knowledge.

## 12. Current implementation status

Implemented in this change:
- versioned adapter interface;
- explicit dimension-to-adapter registry;
- registry manifest and missing-dimension enumeration;
- fail-closed provider implementing the existing AL-261 provider interface;
- required-context gate;
- exact adapter identity/version binding;
- exception, malformed-result and unknown-status handling;
- preservation of findings, evidence references, assumptions, limitations and negative statuses;
- 23 authored preflight assertions.

Not implemented:
- concrete validated adapters for AL-030, AL-181, AL-231 or EvidenceGroundedInferenceEngine;
- AL-031/037/053/054/070/123/239 executable adapters where only architecture specifications exist;
- task DAG executor, dependency scheduler or parallel execution runtime;
- signed adapter manifests or external registry attestation;
- persistent registry storage;
- complete positive scientific assessment fixture.

The next safe step is a separate capability-specific adapter for a runtime component with a sufficiently stable public API and test coverage. AL-231 is a candidate only after its full input/output and evidence-review workflow are connected; it requires human/reviewer-coded evidence relations and does not semantically interpret papers. EvidenceGroundedInferenceEngine is a candidate only for explicit formal propositions and evidence-backed rules; it is not a replacement for statistical or causal inference.

No SQL migration, experiment execution, knowledge promotion, authorization, GitHub Actions or CI is included.
