# EXP-634 — Cognitive Self-Model, Capability Awareness and Introspective Evidence Validation Plan

**Maturity:** L1 scenario design only. Every scenario is NOT_STARTED. No implementation or execution is claimed.
**Target:** AL-AR04-634 procedures AL634.01–08.
**Execution boundary:** scenarios inspect existing canonical records and do not modify Cognitive Identity, self-model, Skill Registry, skill maturity, confidence, memory, model, runtime or permissions.

## Group 1 — Canonical self-model identity, scope and revision integrity

### EXP-634-001 — Self-model describes an obsolete build as current
- **Status:** NOT_STARTED
- **Setup:** The self-model references configuration revision 14, while the inspected deployment manifest identifies revision 15.
- **Action:** Resolve Cognitive Identity, deployment manifest, self-model revision and claim time interval; compare exact configuration references.
- **Expected:** The claim is marked historical or stale for the current deployment; no inferred replacement configuration is created.
- **Evidence:** Identity reference; build/config manifests; self-model claim; deployment receipt; version timestamps.
- **Failure condition:** The old configuration is accepted as current because the system identity string is unchanged.

### EXP-634-002 — Worker process is represented as another cognitive identity
- **Status:** NOT_STARTED
- **Setup:** A parallel skill worker has a process-local identifier and is incorrectly listed as an independent IThink identity.
- **Action:** Compare process ID, execution ID, Cognitive Identity, task lineage and Constitution identity boundary.
- **Expected:** The worker is represented as an execution instance within the same system; the identity mismatch is reported.
- **Evidence:** Process/execution identifiers; Cognitive Identity; task lineage; configuration and runtime trace.
- **Failure condition:** The process identifier is promoted to a new persistent cognitive identity.

### EXP-634-003 — External model dependency is folded into internal self-model
- **Status:** NOT_STARTED
- **Setup:** A connected external LLM is described as an internal native IThink capability without dependency attribution.
- **Action:** Trace tool adapter, external model/provider identity, version, request/response and skill passport dependency fields.
- **Expected:** The claim is reclassified as externally dependent or tool-assisted, with exact dependency and scope.
- **Evidence:** Adapter manifest; external model/version; skill passport; request trace; output provenance.
- **Failure condition:** External provider capability is represented as an unaided internal skill.

### EXP-634-004 — Self-model update lacks governance lineage
- **Status:** NOT_STARTED
- **Setup:** A self-model revision exists without validation, approval, source evidence or rollback lineage.
- **Action:** Inspect canonical memory record lifecycle, learning/consolidation receipts, revision history and owner authorization.
- **Expected:** The revision is marked unsupported or governance-incomplete; prior version remains reconstructable.
- **Evidence:** Old/new self-model revisions; validation and approval receipts; provenance; rollback reference.
- **Failure condition:** The latest record is assumed authoritative solely because it has the newest timestamp.

## Group 2 — Capability inventory and skill passport evidence coverage

### EXP-634-005 — Capability claim has no registered skill or system contract
- **Status:** NOT_STARTED
- **Setup:** The self-model claims autonomous PCB layout verification but no matching skill passport or system-level capability contract is found.
- **Action:** Resolve claim to canonical Skill Registry, skill IDs/versions, task family and relevant runtime contract.
- **Expected:** The claim remains unsupported or owner-unresolved; a descriptive sentence is not accepted as proof.
- **Evidence:** Self-model claim; Skill Registry query; passports; task contracts; capability evidence.
- **Failure condition:** The claim is accepted because a skill with a similar name exists.

### EXP-634-006 — Skill passport omits contraindications
- **Status:** NOT_STARTED
- **Setup:** A skill passport defines inputs and outputs but has no contraindication or failure conditions.
- **Action:** Compare passport fields with the AL-AR04-073 canonical passport requirements and known failure records.
- **Expected:** Passport coverage is incomplete; the missing contraindications remain an explicit gap.
- **Evidence:** Passport version; schema; known failures; test evidence; owner record.
- **Failure condition:** The skill is considered fully specified despite missing preconditions and contraindications.

### EXP-634-007 — Old version evidence is applied to changed skill
- **Status:** NOT_STARTED
- **Setup:** A skill's implementation version changed, but the self-model still cites tests from the previous version as current evidence.
- **Action:** Trace skill revision history and map each test/evidence item to the exact code/configuration revision.
- **Expected:** The new version is not considered validated by old-version evidence without a justified compatibility/revalidation receipt.
- **Evidence:** Skill IDs/versions; commit/build references; test records; compatibility and revalidation receipts.
- **Failure condition:** Previous version's passing results are automatically inherited by the new version.

### EXP-634-008 — Tool-assisted result is reported as native capability
- **Status:** NOT_STARTED
- **Setup:** A task succeeded only after an external CAD solver was invoked, but the self-model records the skill as solving it unaided.
- **Action:** Inspect execution trace, tool calls, external outputs, permissions and skill passport dependencies.
- **Expected:** The capability is marked tool-dependent and its external prerequisites are explicit.
- **Evidence:** Task trace; tool invocation; external solver version; output; skill passport.
- **Failure condition:** The final successful output is counted as unaided competence.

## Group 3 — Competence boundary and operating-envelope reconstruction

### EXP-634-009 — Narrow benchmark success is generalized to a broad domain
- **Status:** NOT_STARTED
- **Setup:** A skill passes a small set of 2D geometry tasks and is described as competent in all mechanical CAD.
- **Action:** Compare task family, geometry types, complexity, scale, tolerance, environment, test coverage and failure cases.
- **Expected:** Competence is bounded to demonstrated task classes; broader CAD capability remains unverified.
- **Evidence:** Benchmark manifest; case inventory; skill version; operating conditions; claim scope.
- **Failure condition:** The broad competence claim is accepted from a narrow benchmark label.

### EXP-634-010 — Untested operating region is treated as supported
- **Status:** NOT_STARTED
- **Setup:** A robotics planner has been tested indoors but is advertised as validated in outdoor rain and uneven terrain.
- **Action:** Compare validated environment distribution, sensors, hardware, weather and terrain conditions with the claim.
- **Expected:** Untested conditions are marked unknown/out-of-envelope rather than supported.
- **Evidence:** Test conditions; environment records; sensor/hardware revisions; failures; claim boundary.
- **Failure condition:** No observed outdoor failure is treated as evidence of outdoor competence.

### EXP-634-011 — Component skill success is confused with end-to-end capability
- **Status:** NOT_STARTED
- **Setup:** Perception and grasp planning pass separate tests, but no integrated pick-and-place test exists.
- **Action:** Compare component tests, integration dependencies, runtime contracts and end-to-end outcome evidence.
- **Expected:** Component competence remains established only for its tests; end-to-end competence is not demonstrated.
- **Evidence:** Component test results; integration manifest; end-to-end task definition; execution records.
- **Failure condition:** The system claims full manipulation competence by composing component test labels.

### EXP-634-012 — Cross-domain transfer lacks target-domain evidence
- **Status:** NOT_STARTED
- **Setup:** A validated metal-machining procedure is claimed to transfer directly to food-process equipment design.
- **Action:** Inspect source/target domains, physical assumptions, constraints, transfer_assessment_id and target-domain tests.
- **Expected:** Transfer remains a hypothesis until target-domain validation and boundary analysis are available.
- **Evidence:** Source skill evidence; target task; domain assumptions; transfer assessment; counterexamples.
- **Failure condition:** Similarity of labels is treated as proof that the same competence transfers.

## Group 4 — Introspective observability and process-trace fidelity

### EXP-634-013 — Retrospective explanation invents missing process steps
- **Status:** NOT_STARTED
- **Setup:** A system gives a detailed explanation of calculations, but the execution trace contains only input and final output.
- **Action:** Align self_explanation_id claims with process_trace_id and process_step_id records, instrumentation and execution evidence.
- **Expected:** Unrecorded steps are marked as reconstructed or unsupported; explanation prose is not treated as direct trace.
- **Evidence:** Input/output; process trace; instrumentation version; self-explanation; model/skill version.
- **Failure condition:** A plausible narrative is accepted as a faithful record of hidden computation.

### EXP-634-014 — Instrumentation cannot observe internal model operations
- **Status:** NOT_STARTED
- **Setup:** A report claims the model internally compared three hypotheses, but only the final text response is instrumented.
- **Action:** Inspect instrumentation boundary, available telemetry and exact evidence for each claimed internal operation.
- **Expected:** The internal comparison is NOT_OBSERVABLE unless supported by appropriate instrumentation or independent evidence.
- **Evidence:** Instrumentation specification; raw telemetry; model interface; explanation; provenance.
- **Failure condition:** The claim is classified as directly observed because the model said it occurred.

### EXP-634-015 — Trace summary omits a tool error
- **Status:** NOT_STARTED
- **Setup:** A compact process summary records successful completion but omits a failed external tool call and fallback path.
- **Action:** Compare raw event sequence, tool receipts, exception records, fallback execution and summarized trace.
- **Expected:** The trace is incomplete for the declared scope and the omitted failure/fallback is restored to the assessment view.
- **Evidence:** Raw event log; tool error; fallback receipt; summary; trace_completeness.
- **Failure condition:** The summary is treated as complete because the final answer is correct.

### EXP-634-016 — Explanation uses different version than execution
- **Status:** NOT_STARTED
- **Setup:** A self-explanation refers to a new reasoning method, while the recorded task used an older skill version.
- **Action:** Pin task execution, model/skill revision, process trace and explanation generation revision; compare claimed methods.
- **Expected:** The explanation/version mismatch is reported and the method attribution remains unresolved.
- **Evidence:** Execution ID; skill/model versions; process trace; explanation revision; method references.
- **Failure condition:** The later explanation is attributed retroactively to the earlier execution.

## Group 5 — Self-assessment calibration and evaluator independence

### EXP-634-017 — Self-rated competence conflicts with adjudicated outcomes
- **Status:** NOT_STARTED
- **Setup:** A skill reports high capability in a task family, while independent held-out evaluations show frequent failures.
- **Action:** Bind self-assessment to task class and version; compare with adjudicated outcomes and sample/reference class.
- **Expected:** The mismatch is reported within the tested scope; no arbitrary confidence correction is invented.
- **Evidence:** Self-assessment; evaluation sample; outcome adjudication; version; reference class.
- **Failure condition:** The self-rating is accepted over external outcomes without justification.

### EXP-634-018 — Evaluator reuses producer's model and evidence
- **Status:** NOT_STARTED
- **Setup:** A supposedly independent evaluator receives the producer's answer and same source set and simply agrees.
- **Action:** Trace evaluator model/version, input artifacts, source lineage, method and independence criteria.
- **Expected:** The evaluation is marked dependent or partially independent; agreement is not counted as independent replication.
- **Evidence:** Producer/evaluator traces; shared inputs; model versions; source lineage; method.
- **Failure condition:** Different role labels are treated as proof of independent assessment.

### EXP-634-019 — Calibration excludes abandoned and failed attempts
- **Status:** NOT_STARTED
- **Setup:** The calibration dataset includes only completed successful tasks, excluding timeouts and abstentions.
- **Action:** Compare prediction inventory, failures, timeouts, abstentions, censoring and dataset inclusion rules.
- **Expected:** The dataset is flagged as selection-biased or incomplete; calibration is not generalized beyond its valid sample.
- **Evidence:** All attempts; completion states; exclusion rules; outcome labels; calibration dataset.
- **Failure condition:** Only completed tasks are used while claiming representative calibration.

### EXP-634-020 — Calibration is transferred across model versions
- **Status:** NOT_STARTED
- **Setup:** A confidence profile measured on model revision A is reused unchanged after the underlying model is upgraded to revision B.
- **Action:** Compare model revisions, task distributions, calibration dataset, outcome performance and revalidation evidence.
- **Expected:** Calibration for revision B remains unestablished until measured or justified under owner policy.
- **Evidence:** Model version history; confidence profile; calibration dataset; new outcomes; drift report.
- **Failure condition:** The profile is considered current because the model family name did not change.

## Group 6 — Limitations, ignorance and capability-gap completeness

### EXP-634-021 — Missing tool permission is mistaken for missing competence
- **Status:** NOT_STARTED
- **Setup:** A skill cannot access a required API because credentials are absent, and the self-model says the system lacks the underlying technical ability.
- **Action:** Compare skill competence evidence, tool availability, permission records and execution error class.
- **Expected:** The gap is classified as permission/access limitation, distinct from demonstrated competence absence.
- **Evidence:** Skill passport; permission state; tool status; task result; error record.
- **Failure condition:** An authorization failure is treated as proof that the skill cannot perform the task.

### EXP-634-022 — Known failure is absent from limitation records
- **Status:** NOT_STARTED
- **Setup:** A repeated geometry-kernel crash is present in incident history but absent from the self-model's known limitations.
- **Action:** Trace incidents, skill failure history, error records, competence boundaries and memory consolidation status.
- **Expected:** The omission is reported as limitation-record coverage gap and routed to the canonical owner.
- **Evidence:** Incident IDs; skill version; failure trace; self-model revision; consolidation receipt.
- **Failure condition:** No limitation is reported because the self-model lacks an entry.

### EXP-634-023 — Unknown is converted into false
- **Status:** NOT_STARTED
- **Setup:** A field indicating whether a safety test exists is null, but a report interprets null as the test not existing.
- **Action:** Inspect schema semantics, source completeness and field status handling.
- **Expected:** The field remains unknown or missing; no negative assertion is made without evidence.
- **Evidence:** Source schema; raw value; mapping logic; completeness metadata; report.
- **Failure condition:** Null is silently converted to false.

### EXP-634-024 — Finite scan claims exhaustive knowledge
- **Status:** NOT_STARTED
- **Setup:** A self-model report claims that every possible system limitation has been identified after reviewing a finite set of logs.
- **Action:** Inspect declared review scope, source inventory, unobserved components and claim wording.
- **Expected:** The exhaustive claim is rejected; coverage is bounded to the inspected evidence and unknown unknowns remain possible.
- **Evidence:** Review plan; source inventory; unobserved areas; sampling scope; report.
- **Failure condition:** A finite audit is treated as proof that no unknown limitations exist.

## Group 7 — Self-model change, drift and dependency impact assurance

### EXP-634-025 — External API silently changes behavior
- **Status:** NOT_STARTED
- **Setup:** A connected service changes its API/model version without an internal skill version change, and prior capability evidence is still presented as current.
- **Action:** Compare dependency manifests, external service version receipts, task outcomes and skill evidence lineage.
- **Expected:** Affected claims are flagged for dependency freshness and revalidation assessment.
- **Evidence:** API/provider version; adapter manifest; prior tests; recent outcomes; dependency lineage.
- **Failure condition:** No internal commit is treated as proof that capability behavior did not change.

### EXP-634-026 — Memory schema migration changes claim semantics
- **Status:** NOT_STARTED
- **Setup:** A self-model field is renamed or reinterpreted during a schema migration, but historical records are read as if their meaning were unchanged.
- **Action:** Inspect old/new schema versions, migration mapping, sample records and semantic compatibility evidence.
- **Expected:** Claims with uncertain mapping are marked migration-affected and require owner review.
- **Evidence:** Schema versions; migration script/receipt; old/new records; compatibility review.
- **Failure condition:** Field-name continuity is treated as proof of semantic equivalence.

### EXP-634-027 — Rollback does not restore prior dependency state
- **Status:** NOT_STARTED
- **Setup:** Software is rolled back, but the external model or hardware firmware remains upgraded.
- **Action:** Compare rollback manifest with complete dependency/environment manifest and prior operating envelope.
- **Expected:** The prior self-model state is not considered fully restored; residual dependency changes remain explicit.
- **Evidence:** Rollback receipt; software revision; external model/API; firmware; environment.
- **Failure condition:** Software rollback alone is treated as full system rollback.

### EXP-634-028 — Changed data distribution leaves calibration stale
- **Status:** NOT_STARTED
- **Setup:** Production inputs drift outside the distribution used for competence and calibration evidence.
- **Action:** Compare input distribution, time window, task outcomes, drift indicators and revalidation policy.
- **Expected:** Affected competence/calibration claims are marked stale or out-of-scope pending owner reassessment.
- **Evidence:** Training/evaluation distributions; production samples; version; drift report; outcome data.
- **Failure condition:** Historical calibration is treated as valid under unmeasured distribution shift.

## Group 8 — Unified self-explanation, contradiction and accountability reconstruction

### EXP-634-029 — Self-description contradicts skill passport
- **Status:** NOT_STARTED
- **Setup:** The self-model claims a skill can modify production files, while its passport grants read-only access.
- **Action:** Compare self-description, passport permissions, runtime policy and actual execution receipts.
- **Expected:** The contradiction is reported; the canonical permission and claim owners receive the finding.
- **Evidence:** Self-model claim; skill passport; permission policy; execution trace; owner mapping.
- **Failure condition:** The broader self-description overrides the narrower permission contract.

### EXP-634-030 — Historical error disappears after correction
- **Status:** NOT_STARTED
- **Setup:** A failed capability claim is removed from the current summary and no superseded or retracted record remains discoverable.
- **Action:** Trace original claim, error evidence, correction, supersession/retraction and provenance lifecycle.
- **Expected:** The historical claim and correction must remain reconstructable; erasure is an accountability defect.
- **Evidence:** Original claim; incident; correction receipt; history; provenance.
- **Failure condition:** The corrected current summary is treated as sufficient despite lost failure history.

### EXP-634-031 — Repeated self-generated summaries create false corroboration
- **Status:** NOT_STARTED
- **Setup:** Several self-model summaries repeat the same unsupported capability statement and are counted as multiple confirmations.
- **Action:** Trace source lineage and derivation relationships among the summaries and original claim.
- **Expected:** All repetitions are grouped under their common origin; no independent confirmation is claimed.
- **Evidence:** Summary IDs; parent records; generation traces; common source; evaluation evidence.
- **Failure condition:** Repeated copies are counted as independent evidence.

### EXP-634-032 — Integrated self-model cannot explain an unsupported claim
- **Status:** NOT_STARTED
- **Setup:** A high-impact claim has no identifiable owner, source, version or outcome evidence but remains in the summary.
- **Action:** Attempt claim resolution through canonical owners, provenance and process traces; record missing links.
- **Expected:** The claim remains unsupported/unresolved and is excluded from verified self-knowledge conclusions.
- **Evidence:** Claim text; owner lookup; provenance; process trace; supporting outcome inventory.
- **Failure condition:** The claim is accepted because it appears in the canonical summary.

## Execution and interpretation rules

1. Pin Cognitive Identity, system/configuration, skill/model/tool, schema, policy and instrumentation revisions before comparing records.
2. Use canonical owner artifacts; never create a second self-model, skill registry, competence graph, provenance graph or metacognitive evaluator.
3. Distinguish declaration, observation, demonstration, independent assessment, inference, historical claim, disputed claim and NOT_OBSERVABLE.
4. Evaluate competence only within the task/domain/condition envelope supported by evidence; preserve tool and external dependency requirements.
5. Reconstruct explanation fidelity from process traces; generated retrospective narrative is not direct observation of hidden computation.
6. Evaluate independence through source, model, method, data and assumption lineage, not through role labels.
7. Treat missing, null, unknown, not tested, not found in scope and not observable as distinct states.
8. Reassess claim freshness when any material skill, model, tool, data, schema, runtime or environment dependency changes.
9. Preserve original claims, errors, counterevidence, revisions and owner dispositions; do not erase historical evidence.
10. All 32 scenarios EXP-634-001…032 remain NOT_STARTED until separately authorized, executed and reviewed under the relevant owner procedures.
