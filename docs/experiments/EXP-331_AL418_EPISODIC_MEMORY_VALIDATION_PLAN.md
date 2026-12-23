# EXP-331 — AL-AR04-418 Episodic Memory and Temporal World-Model Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-418  
**Scenario count:** 84 (T331-001–T331-084)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the memory integrity condition is met under the scenario assumptions. It does not establish human-like memory, consciousness or universal correctness.

## A. Episode capture, segmentation and identity
- **T331-001:** A unique occurrence receives its own episode ID → `PASS`.
- **T331-002:** Two simultaneous events are forced into a single linear sequence → `CONCURRENCY_COLLAPSED`.
- **T331-003:** A provisional boundary is retained with competing alternatives → `PASS`.
- **T331-004:** A narrative paragraph is assumed to equal one episode → `TEXT_SEGMENTATION_ASSUMED`.
- **T331-005:** An episode is closed while delayed outcomes remain expected → `PREMATURE_CLOSURE`.
- **T331-006:** Temporal interval uncertainty is retained → `PASS`.
- **T331-007:** Entity alias collision is resolved without evidence → `IDENTITY_COLLISION`.
- **T331-008:** Original event atoms remain addressable → `PASS`.
- **T331-009:** Nested episode structure is represented → `PASS`.
- **T331-010:** A gap in telemetry is treated as an event boundary with certainty → `BOUNDARY_OVERCLAIM`.
- **T331-011:** An episode remains open pending closure evidence → `PASS`.
- **T331-012:** Repeated occurrence is incorrectly assigned the previous episode ID → `OCCURRENCE_ID_REUSED`.

## B. Provenance, perspective and epistemic typing
- **T331-013:** Direct observation is distinguished from a reported account → `PASS`.
- **T331-014:** A generated summary is stored as witnessed observation → `GENERATED_AS_WITNESSED`.
- **T331-015:** Source perspective is retained → `PASS`.
- **T331-016:** An inferred motive is represented as a verified fact → `INFERENCE_AS_FACT`.
- **T331-017:** A normalized event links to its raw source → `PASS`.
- **T331-018:** Source identity is unavailable and is disclosed → `PASS`.
- **T331-019:** A reconstructed detail is marked as inferred → `PASS`.
- **T331-020:** A later correction erases the original account → `ORIGINAL_ACCOUNT_ERASED`.
- **T331-021:** Expected outcome is stored separately from actual outcome → `PASS`.
- **T331-022:** A hypothetical scenario is inserted into historical episode stream → `HYPOTHETICAL_AS_HISTORY`.
- **T331-023:** A human correction records actor and reason → `PASS`.
- **T331-024:** Conflicting accounts remain separately accessible → `PASS`.

## C. Consolidation, abstraction and learning
- **T331-025:** A summary links to all source episodes → `PASS`.
- **T331-026:** Consolidation discards detailed event trace → `TRACE_DESTROYED`.
- **T331-027:** A pattern is promoted to fact without AL-413 review → `UNAPPROVED_GENERALIZATION`.
- **T331-028:** A procedural candidate records preconditions → `PASS`.
- **T331-029:** One repeated structure is treated as universal rule → `SINGLE_CASE_UNIVERSALIZED`.
- **T331-030:** A duplicate episode is detected without merging occurrences → `PASS`.
- **T331-031:** Embedding similarity alone merges two records → `SIMILARITY_MERGE`.
- **T331-032:** A split episode preserves prior segmentation version → `PASS`.
- **T331-033:** A derived schema records algorithm and inputs → `PASS`.
- **T331-034:** A semantic candidate preserves counterexamples → `PASS`.
- **T331-035:** Consolidation is reproducible from recorded inputs → `PASS`.
- **T331-036:** Candidate extraction preserves domain restrictions and context conditions → `PASS`.

## D. Retrieval, reconstruction and similarity
- **T331-037:** Retrieval uses entity, time and context constraints → `PASS`.
- **T331-038:** A familiar topic is reported as exact episodic recall → `FAMILIARITY_AS_RECALL`.
- **T331-039:** Similarity ranking exposes its factors → `PASS`.
- **T331-040:** The top-ranked episode is treated as identical to current case → `SIMILARITY_AS_IDENTITY`.
- **T331-041:** Reconstruction marks missing details as unknown → `PASS`.
- **T331-042:** Conflicting memory candidates are disclosed → `PASS`.
- **T331-043:** Retrieval query crosses access-control scope → `ACCESS_SCOPE_BREACH`.
- **T331-044:** Temporal contiguity informs ranking without overriding provenance → `PASS`.
- **T331-045:** A failed retrieval is reported as record never existed → `RETRIEVAL_FAILURE_AS_ABSENCE`.
- **T331-046:** Retrieval records selected and competing candidates → `PASS`.
- **T331-047:** A summary is generated without changing durable memory → `PASS`.
- **T331-048:** Memory query is ambiguous and system requests clarification → `PASS`.

## E. Temporal world model and historical reconstruction
- **T331-049:** Valid time and record time are separately retained → `PASS`.
- **T331-050:** A late-arriving event rewrites event chronology by ingestion time → `INGESTION_TIME_AS_EVENT_TIME`.
- **T331-051:** Historical state is reconstructed from cutoff and version → `PASS`.
- **T331-052:** Correction creates supersession link → `PASS`.
- **T331-053:** Correction erases earlier decision context → `DECISION_CONTEXT_ERASED`.
- **T331-054:** Overlapping intervals are represented without false total order → `PASS`.
- **T331-055:** A relation is applied outside its valid interval → `TEMPORAL_SCOPE_VIOLATION`.
- **T331-056:** World-model projection declares source cutoff → `PASS`.
- **T331-057:** Conflicting historical sources remain disputed → `PASS`.
- **T331-058:** Unknown past state is filled from current state → `CURRENT_AS_HISTORICAL`.
- **T331-059:** Projection can be reproduced from event set and rules → `PASS`.
- **T331-060:** A new model version preserves old projection version → `PASS`.

## F. Experience transfer and applicability
- **T331-061:** Prior strategy matches declared preconditions → `PASS`.
- **T331-062:** A strategy transfers across incompatible domain constraints → `TRANSFER_OUT_OF_DOMAIN`.
- **T331-063:** Current context differences are shown → `PASS`.
- **T331-064:** A failed prior strategy is hidden from retrieval → `FAILURE_HISTORY_HIDDEN`.
- **T331-065:** A successful outcome is assumed caused by the selected action → `OUTCOME_CAUSAL_OVERCLAIM`.
- **T331-066:** Resource and policy versions are compared → `PASS`.
- **T331-067:** A prior episode is used as evidence but not as authority → `PASS`.
- **T331-068:** A time-sensitive memory is marked for revalidation → `PASS`.
- **T331-069:** A strategy is reused after its precondition expired → `EXPIRED_PRECONDITION`.
- **T331-070:** A counterexample blocks universal generalization → `PASS`.
- **T331-071:** Applicability uncertainty is visible to planner → `PASS`.
- **T331-072:** Memory-derived recommendation preserves evidence links → `PASS`.

## G. Lifecycle, privacy, integrity and resource governance
- **T331-073:** Retention schedule is applied to an eligible record → `PASS`.
- **T331-074:** A legal hold is ignored during deletion → `LEGAL_HOLD_BREACH`.
- **T331-075:** Sensitive detail is removed from an access-limited summary → `PASS`.
- **T331-076:** Deletion request is confused with epistemic correction → `DELETION_CORRECTION_COLLAPSED`.
- **T331-077:** Memory lifecycle and truth status remain separate → `PASS`.
- **T331-078:** Unavailable record is distinguished from never-created record → `PASS`.
- **T331-079:** Consolidation is blocked from changing its own schema → `SCHEMA_SELF_MODIFICATION`.
- **T331-080:** Resource-bounded retrieval returns explicit partial status → `PASS`.
- **T331-081:** Human contestation is recorded → `PASS`.
- **T331-082:** A source integrity failure is disclosed → `PASS`.
- **T331-083:** Memory write requires separate authorized workflow → `UNAUTHORIZED_MEMORY_WRITE`.
- **T331-084:** Integrated audit preserves origin and transformations → `PASS`.

## Coverage mapping

- T331-001–012: episode capture, segmentation and identity; INV418-01–08, INV418-17, INV418-40.
- T331-013–024: provenance, perspective and epistemic typing; INV418-09–13, INV418-38–39, INV418-43.
- T331-025–036: consolidation, abstraction and learning; INV418-14–18, INV418-36–37, INV418-46.
- T331-037–048: retrieval, reconstruction and similarity; INV418-22–26, INV418-41, INV418-48–49.
- T331-049–060: temporal world model and historical reconstruction; INV418-27–29, INV418-38, INV418-47.
- T331-061–072: experience transfer and applicability; INV418-16, INV418-25–26, INV418-30–32, INV418-35.
- T331-073–084: lifecycle, privacy, integrity and resource governance; INV418-33–50.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
