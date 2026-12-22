# AL-186.12 — Calibration Traceability Graph Verification

**ID:** AL-186.12  
**Version:** 1.0.0  
**Component:** `AGI_php/src/CalibrationTraceabilityVerifier.php`  
**Status:** L1 — initial PHP slice and specification published; tests not run.  
**Parent:** AL-186.11 MeasurementProvenanceValidator.  
**Validation plan:** EXP-118, scenarios T18612-01–T18612-30.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.12 verifies the declared chain of calibration relationships that supports a measurement instrument. It models a working instrument, one or more intermediate reference standards and a declared reference-realization anchor as a directed evidence graph.

The graph direction is from the calibrated entity to the reference entity against which it was calibrated. A valid topology must provide a path from the target working instrument to the declared root basis. A calibration edge is not merely a textual relationship: it carries a calibration record, time, scope, certificate artifact and uncertainty declaration.

The verifier distinguishes:
- graph structure and reference consistency;
- integrity of the supplied certificate bytes;
- temporal applicability of each calibration event;
- measurand/unit/range scope;
- declared uncertainty metadata;
- external authenticity and accreditation claims;
- independently established metrological traceability.

Only the first five are partially checked by this PHP slice. A structurally consistent graph is not proof that the calibrations physically occurred, that certificates are authentic, that laboratories were competent, or that an SI traceability chain is independently established.

## 2. Normative concepts

A calibration chain consists of documented calibrations, each contributing to uncertainty. A graph may branch where a calibration depends on multiple reference standards. AL-186.12 therefore does not assume that every real calibration history is a single linear list.

The present schema represents one outgoing reference edge per calibrated node in its first implementation. The overall graph supports multiple nodes and edges, detects cycles and disconnected nodes, and does not claim to model every multi-reference calibration equation. A later revision must support multiple reference inputs per calibration event with explicit role, contribution and covariance relationships.

A reference-realization anchor is a declared endpoint, not a self-authenticating root of trust. It must identify the basis, realization or reference document and supporting evidence. The verifier cannot independently prove the physical realization of a unit or authenticate the external authority from a file hash.

## 3. Data model

Root object `ithink.calibration-traceability/1.0.0`:
- `traceability_id`;
- `target_instrument_id`;
- `measurand`;
- `unit`;
- `measured_at` — RFC 3339 timestamp with offset;
- `nodes[]`;
- `edges[]`;
- `root_basis`.

### 3.1 Nodes

Each node contains:
- `node_id` — unique graph-local ID;
- `node_type` — WORKING_INSTRUMENT, REFERENCE_STANDARD or REFERENCE_REALIZATION;
- `entity_id` — stable ID of the physical/declared entity;
- `valid_from`, `valid_until`;
- `scope`: measurand, range, unit;
- `uncertainty`: standard_uncertainty, unit, source_ref, independent_recalculation;
- `evidence_status`, `source_ref`;
- optional `certificate_artifact`.

The target working instrument is checked for validity at the measurement timestamp. Reference standards are checked against the calibration event timestamps on edges, because an upstream reference need not remain in service at the later measurement time to have supported an earlier calibration.

### 3.2 Edges

Each edge contains:
- `edge_id`;
- `from_node_id` — calibrated entity;
- `to_node_id` — reference entity;
- `relation = CALIBRATED_AGAINST`;
- `calibration_record`.

The calibration record contains:
- `calibration_id`;
- `calibrated_entity_id`;
- `reference_entity_id`;
- `calibrated_at`;
- `valid_from`, `valid_until`;
- `status`;
- `measurand`, `range`, `unit`;
- `standard_uncertainty`;
- `certificate_artifact`;
- `issuer`;
- `evidence_status`, `source_ref`.

The calibration interval is evaluated at `calibrated_at`, not at the downstream measurement timestamp. This avoids applying the validity of an upstream calibration to the wrong event time.

### 3.3 Root basis

The root basis contains:
- `node_id` referring to a REFERENCE_REALIZATION node;
- `basis_description`;
- `realization_reference`;
- `evidence_artifact`;
- `evidence_status`;
- `source_ref`.

A missing external realization reference is a warning/indeterminate result, not a guessed value.

### 3.4 Artifact descriptor

Every certificate/evidence descriptor contains `artifact_id`, lowercase SHA-256 and exact `byte_length`. If bytes are supplied, the verifier recomputes both values. If bytes are absent, it emits a warning. A digest match proves byte consistency only.

## 4. Graph semantics

1. Node IDs are unique within the graph.
2. Edge IDs are unique within the graph.
3. Every edge endpoint resolves to an existing node.
4. An edge cannot connect a node to itself.
5. The only supported edge relation in version 1.0.0 is CALIBRATED_AGAINST.
6. Each edge has one calibration record.
7. The calibration record's calibrated_entity_id equals the source node entity_id.
8. The reference_entity_id equals the destination node entity_id.
9. Calibration measurand and unit match the graph-level declared measurand and unit.
10. Calibration interval is valid and includes calibrated_at.
11. Both linked nodes must be valid at calibrated_at.
12. The target working instrument node matches target_instrument_id.
13. Root basis resolves to a REFERENCE_REALIZATION node.
14. Root basis has no outgoing reference edge in the child-to-parent direction.
15. The root must be reachable from the target.
16. Cycles are invalid.
17. Nodes not reachable from target are reported as disconnected warnings.
18. The graph may contain more than one path in future schema revisions; version 1.0.0 does not calculate a combined uncertainty across paths.
19. A status other than VALID on an edge calibration cannot be silently promoted to VALID.
20. A missing issuer or uncertain evidence state remains an explicit limitation.

## 5. Temporal semantics

There are three separate times:
- measurement time — when the target instrument produced the measured result;
- calibration event time — when a calibration of one node against its reference was performed;
- calibration validity interval — the interval declared by the calibration record.

The target instrument node must be valid at measurement time. Each edge calibration must be valid at its own calibrated_at timestamp. The source and destination nodes must also be valid at that calibration event. The current component does not model historical corrections, suspension intervals, revocation effective dates, out-of-tolerance discoveries or retrospective invalidation. Those require explicit event records in a later revision.

## 6. Uncertainty semantics

Every node uncertainty record must declare a finite non-negative standard uncertainty and a unit. Every edge calibration record must declare a finite non-negative standard uncertainty. Missing source references and absent independent recalculation are warnings.

The verifier does not:
- add uncertainty contributions arithmetically;
- assume independence;
- infer covariance as zero;
- convert units;
- calculate sensitivity coefficients;
- propagate uncertainty through multiple calibration steps;
- reconstruct calibration equations;
- calculate degrees of freedom or coverage probability;
- assess whether uncertainty is fit for a downstream acceptance limit.

A later revision must model covariance, sensitivity coefficients, calibration corrections, distributions, degrees of freedom and the exact propagation equation. The current output explicitly sets `combined_uncertainty_independently_recalculated = false`.

## 7. PHP interface

```php
(new CalibrationTraceabilityVerifier())->verify(
    array $traceability,
    array $artifactBytes,
    array $context = []
): array
```

- `traceability`: declared graph object;
- `artifactBytes`: map artifact ID to exact bytes;
- `context`: optional sealed instrument ID, measurand and unit.

Output fields: schema ID/version, verifier version, traceability ID, status, node/edge counts, reachable node IDs, root node ID, issue/warning counts, diagnostics, claims and limitations.

Statuses:
- `DECLARED_CHAIN_CONSISTENT`: no structural issue or warning found in the supplied declaration; not independent traceability certification;
- `INDETERMINATE`: warnings or missing/unverified evidence remain;
- `INVALID`: structural contradiction, broken reference, cycle, invalid interval, scope mismatch or other hard failure.

## 8. Diagnostic families

Required fields/schema: REQUIRED_FIELD_MISSING, SCHEMA_ID_UNSUPPORTED, SCHEMA_VERSION_UNSUPPORTED.  
Root and target: TARGET_INSTRUMENT_CONTEXT_MISMATCH, TARGET_INSTRUMENT_NODE_NOT_FOUND, ROOT_BASIS_NODE_NOT_FOUND, ROOT_BASIS_NOT_REFERENCE_REALIZATION, ROOT_BASIS_NOT_REACHABLE_FROM_TARGET, ROOT_BASIS_HAS_PARENT.  
Graph: TRACEABILITY_NODES_INVALID, TRACEABILITY_EDGES_INVALID, TRACEABILITY_NODE_INVALID, NODE_ID_MISSING_OR_DUPLICATE, NODE_TYPE_UNSUPPORTED, EDGE_ID_MISSING_OR_DUPLICATE, EDGE_ENDPOINT_INVALID, EDGE_RELATION_UNSUPPORTED, TRACEABILITY_GRAPH_CYCLE, TRACEABILITY_NODE_DISCONNECTED, TRACEABILITY_CHAIN_TERMINATES_BEFORE_ROOT.  
Calibration: EDGE_CALIBRATION_RECORD_MISSING, EDGE_CALIBRATION_FIELD_MISSING, EDGE_CALIBRATION_INTERVAL_INVALID, EDGE_CALIBRATION_TIMESTAMP_INVALID, EDGE_CALIBRATION_NOT_YET_VALID, EDGE_CALIBRATION_EXPIRED, EDGE_CALIBRATION_STATUS_NOT_VALID, EDGE_CALIBRATED_ENTITY_MISMATCH, EDGE_REFERENCE_ENTITY_MISMATCH, EDGE_MEASURAND_SCOPE_MISMATCH, EDGE_UNIT_SCOPE_MISMATCH, EDGE_CALIBRATION_UNCERTAINTY_INVALID.  
Evidence: ARTIFACT_DESCRIPTOR_INVALID, ARTIFACT_BYTES_NOT_SUPPLIED, ARTIFACT_SHA256_MISMATCH, ARTIFACT_LENGTH_MISMATCH, EVIDENCE_STATUS_INVALID, EVIDENCE_NOT_DIRECTLY_OBSERVED, EVIDENCE_SOURCE_REFERENCE_MISSING.  
Uncertainty/scope: NODE_SCOPE_INCOMPLETE_OR_MISMATCHED, NODE_UNCERTAINTY_RECORD_INVALID, NODE_STANDARD_UNCERTAINTY_INVALID, NODE_UNCERTAINTY_UNIT_MISSING, NODE_UNCERTAINTY_SOURCE_UNKNOWN, NODE_UNCERTAINTY_NOT_INDEPENDENTLY_RECALCULATED.

Each diagnostic carries a stable code and a JSON-like path. Diagnostics must not expose raw certificate bytes, secrets or private operator information.

## 9. Procedures AL18612.01–AL18612.40

01. Parse the declared schema and reject unsupported versions.
02. Validate root identifiers and measurement timestamp.
03. Validate target instrument context.
04. Validate node list shape and non-empty graph.
05. Validate node IDs and detect duplicates.
06. Validate supported node types.
07. Validate entity identifiers.
08. Validate node validity intervals.
09. Check target instrument validity at measurement time.
10. Validate node measurand/range/unit scope.
11. Validate uncertainty record structure and finite non-negative values.
12. Validate evidence status without upgrading UNKNOWN/INFERRED.
13. Validate optional certificate artifact descriptors.
14. Validate edge list shape.
15. Validate edge IDs and detect duplicates.
16. Resolve source and destination node references.
17. Reject self-referential edges.
18. Validate CALIBRATED_AGAINST relation.
19. Require a calibration record on every edge.
20. Match calibrated entity to source node.
21. Match reference entity to destination node.
22. Validate calibration event timestamp.
23. Validate calibration validity interval at calibration event time.
24. Validate both linked nodes at calibration event time.
25. Validate calibration status and preserve non-VALID states.
26. Match measurand and unit.
27. Validate calibration standard uncertainty.
28. Verify certificate SHA-256 and byte length where bytes exist.
29. Preserve issuer and evidence authentication limitations.
30. Resolve root basis node.
31. Require root node type REFERENCE_REALIZATION.
32. Check root has no parent edge.
33. Detect directed graph cycles.
34. Traverse from target and calculate reachable node IDs.
35. Require root to be reachable from target.
36. Report disconnected nodes.
37. Report paths terminating before root.
38. Compare sealed context instrument/measurand/unit.
39. Produce deterministic status, claims, limitations and diagnostics.
40. Pass the result to AL-186.11/AL-186.10 without upgrading authenticity or scientific validity.

## 10. Invariants INV18612-01–INV18612-40

01. Schema ID is fixed and explicit.
02. Schema version is fixed and explicit.
03. Traceability ID is non-empty.
04. Target instrument ID is non-empty.
05. Measurand and unit are explicit.
06. Measurement timestamp is valid.
07. Node IDs are unique.
08. Edge IDs are unique.
09. Node types belong to the declared enumeration.
10. Every node has an entity ID.
11. Node intervals are not inverted.
12. Target instrument is valid at measurement time.
13. Reference nodes are checked at calibration event time, not blindly at measurement time.
14. Node scope includes the declared measurand.
15. Node scope unit matches graph unit.
16. Node uncertainty is finite and non-negative.
17. Uncertainty units are explicit.
18. Uncertainty sources are not fabricated.
19. Unknown evidence remains unknown.
20. Every edge endpoint resolves.
21. Self-edges are prohibited.
22. Only declared edge relations are accepted.
23. Every edge carries a calibration record.
24. Calibrated entity matches source node.
25. Reference entity matches destination node.
26. Calibration event timestamp is explicit.
27. Calibration interval contains calibration event time.
28. Both linked nodes are valid at calibration event time.
29. Calibration status is not silently promoted.
30. Calibration measurand matches graph measurand.
31. Calibration unit matches graph unit.
32. Calibration uncertainty is finite and non-negative.
33. Artifact digest is recalculated from supplied bytes.
34. Artifact length is recalculated from supplied bytes.
35. Digest integrity is not authenticity.
36. Root basis resolves to a realization node.
37. Root is reachable from target.
38. Cycles are rejected.
39. Disconnected nodes are surfaced.
40. Declared graph consistency is not independent metrological traceability.

## 11. Test scenarios T18612-01–T18612-30

01. Complete declared chain: working instrument → reference standard → realization anchor.
02. Missing traceability ID.
03. Unsupported schema version.
04. Duplicate node ID.
05. Unsupported node type.
06. Missing entity ID.
07. Inverted node validity interval.
08. Target instrument does not match sealed context.
09. Target instrument invalid at measurement time.
10. Node scope measurand mismatch.
11. Node scope unit mismatch.
12. Negative or non-finite node uncertainty.
13. Missing uncertainty source reference.
14. Duplicate edge ID.
15. Edge endpoint references unknown node.
16. Self-referential edge.
17. Unsupported edge relation.
18. Edge calibration record absent.
19. Calibrated entity does not match source node.
20. Reference entity does not match destination node.
21. Missing calibrated_at timestamp.
22. Calibration interval does not include calibrated_at.
23. Calibration status SUSPENDED/REVOKED/UNKNOWN.
24. Edge measurand or unit mismatch.
25. Negative or non-finite edge uncertainty.
26. Certificate bytes missing.
27. Certificate SHA-256 mismatch.
28. Root basis missing or wrong node type.
29. Graph contains cycle or root unreachable.
30. Valid declared graph with unknown issuer authenticity: not authenticated and not independently traceable.

## 12. Security and immutability

The verifier treats all imported metadata as untrusted data. It does not execute embedded document content, macros, scripts or commands. It does not fetch private external references automatically. It does not mutate certificates, raw data, calibration records or source experiment records. Normalization, if needed, must produce a separate derived artifact with parent IDs and hashes.

Private identities and laboratory credentials must not be copied into public reports. Public diagnostics should use controlled identifiers and paths. Any trust verification must run in a separate module with explicit trust anchors, revocation policy, timestamp source and retained verification evidence.

## 13. Integration

AL-186.11 may attach the AL-186.12 report to a measurement provenance assessment. If the measurement acceptance criterion requires traceability, `INDETERMINATE` or `INVALID` traceability must not become PASS. If traceability is not required by the criterion, numeric comparison may be retained as a separate result, but must not be labelled independently traceable.

AL-186.10 must preserve provenance status and must not turn graph connectivity into a scientific validity claim. AL-186.09 must carry the report digest and limitations into the reproducibility report. No component may rewrite the sealed ReplayPlan or the original calibration artifacts.

## 14. Known implementation limits

The PHP slice implements basic directed graph traversal, duplicate and endpoint checks, cycle detection, root reachability, declared entity linkage, temporal checks, scope equality, uncertainty non-negativity and artifact byte digest/length checks.

It does not authenticate signatures or certificate issuers; query accreditation registries; validate reference standard certificates externally; support multi-input calibration equations; propagate uncertainty through the graph; evaluate covariance; interpret numeric calibration ranges; validate correction curves/interpolation/extrapolation; model revocation and out-of-tolerance events; prove physical instrument identity; or establish SI realization independently.

The node range is currently a non-empty declared field, not a dimensionally evaluated numeric interval. Unit equality is string equality, not semantic unit conversion. These limitations must remain visible.

## 15. Acceptance and maturity

Acceptance requires:
1. all 30 scenarios implemented as executable tests;
2. negative tests assert exact diagnostic codes;
3. byte-integrity tests use real bytes;
4. deterministic output for identical inputs and validator version;
5. root reachability and cycle cases are tested;
6. temporal checks use calibration event time;
7. disconnected evidence is not silently discarded;
8. no original evidence is mutated;
9. EXP-118 and README are updated;
10. tests are run locally and reviewed before any maturity upgrade.

No tests, GitHub Actions or CI are run as part of this publication. AL-186.12 remains L1.

## 16. Scientific and normative references

- JCGM 200:2012 (VIM), International Vocabulary of Metrology — calibration, measurement result and metrological traceability terminology.
- JCGM 100:2008 (GUM), Evaluation of measurement data — Guide to the Expression of Uncertainty in Measurement.
- ISO/IEC 17025:2017 — competence of testing and calibration laboratories.
- NIST Policy on Metrological Traceability — documented calibration chains and uncertainty.
- ILAC P10 — policy on metrological traceability of measurement results.

These references are conceptual and normative anchors; their mention does not certify the implementation. Applicability and current editions must be checked for any regulated or accredited use.

**Conclusion:** AL-186.12 makes the declared calibration chain a graph that can be inspected for broken links, cycles, temporal errors, scope mismatches and missing evidence, while keeping external authenticity and independent metrological traceability as separate claims.
