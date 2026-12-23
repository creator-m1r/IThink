# EXP-336 — AL-AR04-423 World Model Construction and Knowledge Integration Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-423  
**Scenario count:** 84 (T336-001–T336-084)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the specified representation, evidence, scope or governance property is satisfied. It does not establish that a model fully or correctly represents the world.

## A. Ontology, entities and identity
- **T336-001:** World model declares domain, purpose and exclusions → `PASS`.
- **T336-002:** Same name is incorrectly treated as same entity → `IDENTITY_AMBIGUOUS`.
- **T336-003:** Entity identity has multiple unresolved candidates → `IDENTITY_AMBIGUOUS`.
- **T336-004:** Entity is merged despite conflicting identifiers and attributes → `IDENTITY_CONFLICT`.
- **T336-005:** Entity splits into two tracked successors → `PASS`.
- **T336-006:** Entity lifecycle event lacks source evidence → `PROVENANCE_MISSING`.
- **T336-007:** Relation has no declared type → `RELATION_UNTYPED`.
- **T336-008:** Relation violates domain/range signature → `RELATION_SIGNATURE_INVALID`.
- **T336-009:** A relation is assumed transitive without declaration → `RELATION_SIGNATURE_INVALID`.
- **T336-010:** Cross-domain concept mapping is uncertain → `ALIGNMENT_UNCERTAIN`.
- **T336-011:** Alias is linked without enough identity evidence → `IDENTITY_AMBIGUOUS`.
- **T336-012:** Ontology disjointness constraint is violated → `ONTOLOGY_VIOLATION`.

## B. Properties, units, states and processes
- **T336-013:** Measured quantity retains unit and uncertainty → `PASS`.
- **T336-014:** Temperature value is combined with incompatible unit → `DIMENSION_MISMATCH`.
- **T336-015:** Numeric property has no measurement method or unit → `UNIT_MISSING`.
- **T336-016:** State is mistaken for event occurrence → `STATE_EVENT_CONFUSION`.
- **T336-017:** Event boundaries are supported by observation → `PASS`.
- **T336-018:** Process phases have conditional ordering → `PASS`.
- **T336-019:** Transition is asserted without its guard condition → `TRANSITION_UNSUPPORTED`.
- **T336-020:** Entity state changes with a recorded cause and time → `PASS`.
- **T336-021:** Process is flattened and loses concurrency → `STATE_EVENT_CONFUSION`.
- **T336-022:** State transition violates declared invariant → `TRANSITION_UNSUPPORTED`.
- **T336-023:** Property is context-dependent but context omitted → `SCOPE_UNDECLARED`.
- **T336-024:** Coordinate geometry omits reference system → `SPATIAL_REFERENCE_MISSING`.

## C. Time, space and causal semantics
- **T336-036:** A valid-time interval is updated while record-time history remains intact → `PASS`.
- **T336-025:** Valid time and record time are separately stored → `PASS`.
- **T336-026:** Two intervals have unknown relation due coarse granularity → `TIME_ORDER_UNSUPPORTED`.
- **T336-027:** Temporal ordering is inferred from incomparable timestamps → `TIME_ORDER_UNSUPPORTED`.
- **T336-028:** Spatial points use different reference frames → `SPATIAL_REFERENCE_MISSING`.
- **T336-029:** Association is labeled as causal without intervention or mechanism → `CAUSALITY_UNSUPPORTED`.
- **T336-030:** Causal graph declares potential confounder → `PASS`.
- **T336-031:** Counterfactual is asked without identified causal model → `CAUSAL_MODEL_UNIDENTIFIED`.
- **T336-032:** Intervention query lacks authorization for real experiment → `INTERVENTION_UNAUTHORIZED`.
- **T336-033:** Model distinguishes passive observation from intervention → `PASS`.
- **T336-034:** Causal edge direction is unsupported → `CAUSALITY_UNSUPPORTED`.
- **T336-035:** Rule applies only within declared historical interval → `PASS`.

## D. Knowledge integration, conflict and alternatives
- **T336-048:** Competing models remain separately versioned until evidence supports a merge → `PASS`.
- **T336-037:** Two source assertions agree within same scope → `PASS`.
- **T336-038:** Sources conflict but refer to different time periods → `SCOPE_NONOVERLAP`.
- **T336-039:** Two claims conflict for same entity and interval → `CONTRADICTION_CONFIRMED`.
- **T336-040:** Source conflict is hidden by overwriting one claim → `SOURCE_CONFLICT`.
- **T336-041:** Alternative models are preserved under unresolved evidence → `PASS`.
- **T336-042:** Ontology alignment is forced to exact equivalence without basis → `ALIGNMENT_UNCERTAIN`.
- **T336-043:** A correction is integrated while preserving original source assertion → `PASS`.
- **T336-044:** Source reliability is ignored during integration → `SOURCE_CONFLICT`.
- **T336-045:** Competing model explains a previously unexplained observation → `PASS`.
- **T336-046:** One model is selected without recording selection rationale → `ALTERNATIVE_MODEL_REQUIRED`.
- **T336-047:** Duplicate facts are fused but provenance links are lost → `PROVENANCE_CHAIN_BROKEN`.

## E. Inference, uncertainty and absence
- **T336-060:** A query reports an unknown result when open-world evidence is insufficient → `PASS`.
- **T336-049:** Derived fact stores rule and premise lineage → `PASS`.
- **T336-050:** Inference engine reaches declared resource limit → `INFERENCE_LIMIT_REACHED`.
- **T336-051:** Rule application creates unbounded recursive assertions → `INFERENCE_LIMIT_REACHED`.
- **T336-052:** Missing assertion is treated as explicit negation → `NEGATION_SCOPE_INVALID`.
- **T336-053:** Failed search is interpreted as proof of nonexistence → `NEGATION_SCOPE_INVALID`.
- **T336-054:** Closed-world assumption is explicitly scoped to dataset → `PASS`.
- **T336-055:** Uncertainty is converted to unjustified precise probability → `UNCERTAINTY_UNMODELED`.
- **T336-056:** Inference has no supporting premises → `INFERENCE_UNSUPPORTED`.
- **T336-057:** Contradictory premises produce conditional alternative conclusions → `PASS`.
- **T336-058:** Graph consistency is mistaken for empirical truth → `EMPIRICAL_VALIDITY_UNKNOWN`.
- **T336-059:** Model coverage is incomplete for requested question → `COVERAGE_INCOMPLETE`.

## F. Validation, explanations and drift
- **T336-061:** Ontology shape constraints pass → `PASS`.
- **T336-062:** Constraint validation passes but empirical truth remains unverified → `EMPIRICAL_VALIDITY_UNKNOWN`.
- **T336-063:** Explanation traces conclusion to source spans and rules → `PASS`.
- **T336-064:** Explanation omits a critical assumption → `PROVENANCE_CHAIN_BROKEN`.
- **T336-065:** Retraction is not propagated to dependent inference → `RETRACTION_PROPAGATION_PENDING`.
- **T336-066:** World model changes after authoritative source update → `MODEL_DRIFT_DETECTED`.
- **T336-067:** Model robustness changes under plausible assumption shift → `ROBUSTNESS_INSUFFICIENT`.
- **T336-068:** Coverage is reported relative to declared scope → `PASS`.
- **T336-069:** A model projection is mutated by a consumer → `GOVERNANCE_REQUIRED`.
- **T336-070:** Drift alert is raised without silently overwriting facts → `PASS`.
- **T336-071:** Model version cannot be reconstructed → `PROVENANCE_CHAIN_BROKEN`.
- **T336-072:** Resource exhaustion is reported as incomplete assessment → `PASS`.

## G. Governance, synchronization and lifecycle
- **T336-073:** Specialist model is synchronized with ownership preserved → `PASS`.
- **T336-074:** Domain module attempts to overwrite another domain's canonical record → `GOVERNANCE_REQUIRED`.
- **T336-075:** Model revision includes full dependency impact → `PASS`.
- **T336-076:** AL-423 self-promotes a world-model revision → `PROMOTION_BLOCKED`.
- **T336-077:** AL-413 approval is required for durable promotion → `GOVERNANCE_REQUIRED`.
- **T336-078:** Observation request passes CAN/MAY/SHOULD checks → `PASS`.
- **T336-079:** Real-world measurement is requested without permission → `INTERVENTION_UNAUTHORIZED`.
- **T336-080:** Rollback reference is retained for model revision → `PASS`.
- **T336-081:** Model update omits scope and assumptions → `SCOPE_UNDECLARED`.
- **T336-082:** Drift is detected after entity relationship changes → `MODEL_DRIFT_DETECTED`.
- **T336-083:** Governed revision is approved with evidence dossier → `PASS`.
- **T336-084:** Prior model state remains replayable after promotion → `PASS`.

## Coverage mapping

- T336-001–012: ontology, entities and identity; INV423-01–10.
- T336-013–024: properties, units, states and processes; INV423-09–14, INV423-17.
- T336-025–036: time, space and causal semantics; INV423-15–23.
- T336-037–048: integration, conflicts and alternatives; INV423-24–28, INV423-40.
- T336-049–060: inference, uncertainty and absence; INV423-29–38, INV423-52.
- T336-061–072: validation, explanations and drift; INV423-36–45, INV423-48.
- T336-073–084: governance, synchronization and lifecycle; INV423-39–53.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime world-model engine NOT_IMPLEMENTED. Canonical SQL schema NOT_IMPLEMENTED. Inference runtime NOT_IMPLEMENTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
