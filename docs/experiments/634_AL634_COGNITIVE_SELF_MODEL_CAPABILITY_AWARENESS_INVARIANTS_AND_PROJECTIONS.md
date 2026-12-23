# AL-634 — Unified Cognitive Self-Model and Capability Awareness Invariants and Projections

**Status:** L1 read-only assurance catalogue. Normative assessment obligations, not runtime conformance claims.
**Ownership:** Unified Mind Constitution and AL-AR04-073 own the canonical self-model and Skill Registry; 00AR section 29 owns process-trace/self-explanation interfaces; AL-435 owns metacognitive evaluation; AL-105/107 own confidence and uncertainty/ignorance semantics.

## 1. Invariants

### Canonical self-model identity, scope and revision integrity

- **INV-634-001:** The self-model resolves to the one canonical Cognitive Identity and never establishes an additional internal subject.
- **INV-634-002:** Every assessed self-model claim identifies the exact system/configuration revision and observation interval it describes.
- **INV-634-003:** Historical self-descriptions remain distinguishable from claims about the currently deployed configuration.
- **INV-634-004:** Worker processes, replicas, external models, tools and human collaborators retain their correct internal/external identity boundary.
- **INV-634-005:** A display name, repository name or deployment label is not accepted as proof of Cognitive Identity or configuration.
- **INV-634-006:** Self-model updates are traceable to existing memory and learning governance, including validation, approval, versioning and rollback.
- **INV-634-007:** An absent canonical self-model reference is reported as unresolved and is not repaired by creating a parallel authoritative copy.
- **INV-634-008:** An assessment-local comparison view is not persisted or treated as a new canonical self-model.

### Capability inventory and skill passport evidence coverage

- **INV-634-009:** Every skill-based capability claim resolves to a stable skill_id and exact skill version in the canonical Skill Registry.
- **INV-634-010:** Capability evidence is evaluated against the complete applicable skill passport, including inputs, preconditions, contraindications and output contract.
- **INV-634-011:** A skill description, name or stated intention is not sufficient evidence that the skill can perform its claimed task family.
- **INV-634-012:** Capability maturity is supported by evidence and tests for the exact skill revision rather than inherited automatically from a prior version.
- **INV-634-013:** Unavailable, unexecuted, failed, experimental, permission-blocked and unsupported skills remain distinct states.
- **INV-634-014:** Tool-assisted or externally delegated performance is not represented as unaided internal competence.
- **INV-634-015:** Missing passport fields or evidence remain explicit gaps and are not filled with assumed defaults.
- **INV-634-016:** AL-634 does not add, remove, revise or promote skills or skill passports.

### Competence boundary and operating-envelope reconstruction

- **INV-634-017:** Every competence claim is bounded by task family, domain, conditions, inputs, scale, prerequisites and exact system/skill version.
- **INV-634-018:** Positive benchmark examples do not establish competence outside the tested distribution or operating envelope.
- **INV-634-019:** Negative, boundary, adversarial and counterexample evidence is preserved alongside successful examples.
- **INV-634-020:** Untested conditions are not labeled supported merely because no failure has yet been observed.
- **INV-634-021:** Component-level skill success is not automatically generalized to end-to-end task competence.
- **INV-634-022:** Tool-dependent competence records the required tool, version, availability, access and external dependency conditions.
- **INV-634-023:** Cross-domain or cross-version transfer claims require a canonical transfer assessment for the target scope.
- **INV-634-024:** AL-634 reports competence boundaries but does not rewrite, broaden or narrow canonical owner records.

### Introspective observability and process-trace fidelity

- **INV-634-025:** Every introspective claim is classified as directly observed, instrumented, externally reported, inferred, reconstructed, unavailable or NOT_OBSERVABLE.
- **INV-634-026:** A generated retrospective explanation is not accepted as a faithful process trace without alignment to recorded process steps.
- **INV-634-027:** Trace completeness is declared for a scope and never treated as proof that all internal computations were observed.
- **INV-634-028:** Missing process steps remain missing; they are not inferred solely from fluent or plausible narrative.
- **INV-634-029:** Claims about hidden model mechanisms require suitable measurement evidence and cannot be established by self-report alone.
- **INV-634-030:** Process traces and explanations are pinned to the same task, execution, model/skill version and instrumentation revision before comparison.
- **INV-634-031:** Instrumentation gaps and lossy summaries are preserved as limits on explanation fidelity.
- **INV-634-032:** Functional introspection evidence does not establish subjective experience, consciousness or human-like self-awareness.

### Self-assessment calibration and evaluator independence

- **INV-634-033:** Every self-assessment is bound to an exact capability claim, task, domain, version, context, predicted outcome and time.
- **INV-634-034:** Calibration claims identify their outcome dataset, reference class, inclusion rules, sample size, adjudication and evaluation window.
- **INV-634-035:** Confidence, calibration, task correctness, reliability and competence remain distinct measures.
- **INV-634-036:** Evaluator independence is established through data, model, method and assumption lineage rather than job title or a declared role.
- **INV-634-037:** Shared models, datasets, source documents, assumptions and upstream outputs are recorded as dependencies and cannot be counted as independent replication.
- **INV-634-038:** Calibration estimates are not transferred to untested domains, task classes, tools, versions or shifted distributions.
- **INV-634-039:** Insufficient sample size, censored outcomes and missing adjudication remain explicit and block unsupported calibration claims.
- **INV-634-040:** Conflicting meta-assessments are preserved until the canonical owner records a disposition; AL-634 does not average them away.

### Limitations, ignorance and capability-gap completeness

- **INV-634-041:** Known limitations, unknown prerequisites, unavailable tools, data gaps and unobserved regions remain separately represented.
- **INV-634-042:** Absence of a limitation record is not evidence that no limitation exists.
- **INV-634-043:** Task requirements are compared with actual skill preconditions, data, permissions, tools, runtime and verification capabilities.
- **INV-634-044:** Known failure, near-miss and counterexample evidence is checked against existing limitation and competence records.
- **INV-634-045:** Unknown unknowns cannot be claimed exhaustively enumerated by any finite assessment.
- **INV-634-046:** Coverage statements identify the inspected scope, sources, versions and time interval.
- **INV-634-047:** NOT_OBSERVABLE, NOT_TESTED, NOT_FOUND_IN_SCOPE, NOT_PRESENT and UNKNOWN are not interchangeable statuses.
- **INV-634-048:** AL-634 does not create a second uncertainty/ignorance map or convert unknown values into false or zero.

### Self-model change, drift and dependency impact assurance

- **INV-634-049:** Every assessed change is bound to exact before/after system, skill, model, tool, data, schema or environment revisions.
- **INV-634-050:** Self-model claims retain references to the versions and dependencies on which their supporting evidence relied.
- **INV-634-051:** A changed dependency triggers assessment of affected claims for freshness and revalidation rather than automatic preservation of old validity.
- **INV-634-052:** An unchanged skill identifier does not imply unchanged behavior when its implementation, model, data or environment has changed.
- **INV-634-053:** External API/model changes are represented as dependency changes and are not misattributed to internal competence.
- **INV-634-054:** Rollback and migration claims require evidence that the prior operating envelope and dependencies were actually restored.
- **INV-634-055:** Missing dependency lineage causes dependent claims to be marked unresolved or not revalidated.
- **INV-634-056:** AL-634 does not update versions, invalidate canonical records, roll back software or trigger retraining.

### Unified self-explanation, contradiction and accountability reconstruction

- **INV-634-057:** Each high-impact self-description resolves to canonical evidence, process activity, evaluator, time, revision, uncertainty and accountable owner.
- **INV-634-058:** Claimed capability is checked against skill passport, competence boundary, tool availability, runtime permissions and observed failures.
- **INV-634-059:** Current, historical, disputed and superseded claims remain distinguishable and traceable.
- **INV-634-060:** Contradictions between self-report and observed behavior remain visible until an owner disposition is recorded.
- **INV-634-061:** Corrections and retractions preserve prior claims, counterevidence and provenance rather than erasing the historical record.
- **INV-634-062:** Unsupported claims are not promoted because they are repeated across multiple self-generated summaries.
- **INV-634-063:** An integrated self-model assessment is a temporary projection over canonical records, not a second persistent graph or registry.
- **INV-634-064:** A conclusion of verified self-knowledge is limited to the exact claims, evidence and operating conditions examined.

## 2. Read-only projections

- **PROJ-634-001: Canonical self-model identity and revision.** Cognitive Identity; self-model owner/reference; configuration/build/runtime revisions; represented deployment and environment; claim time intervals; historical/current distinction; internal/external boundary; update and rollback lineage.

- **PROJ-634-002: Capability inventory and passport coverage.** Capability claims; skill IDs/versions; passport field coverage; task families; preconditions/contraindications; dependencies/resources; maturity; tests and outcomes; unavailable/experimental/failed/unsupported states.

- **PROJ-634-003: Competence boundary and operating envelope.** Task/domain/condition envelope; input and scale ranges; prerequisites; supported/conditional/tool-dependent/failed/untested regions; negative and boundary cases; transfer evidence; extrapolation limits.

- **PROJ-634-004: Introspective observability and trace fidelity.** Process trace and instrumentation revisions; process-step alignment; direct/instrumented/external/inferred/reconstructed/NOT_OBSERVABLE classes; missing steps; explanation mismatches; causal limits.

- **PROJ-634-005: Self-assessment calibration and evaluator independence.** Claim-bound self-assessments; confidence and outcome data; reference class and sample; calibration metrics; evaluator/model/data/method lineage; shared dependencies; drift and conflicts.

- **PROJ-634-006: Limitations, ignorance and capability gaps.** Known limitations; unknown prerequisites; unavailable resources; permissions; missing data; known failures/near misses; unobserved and untested regions; inspected coverage scope.

- **PROJ-634-007: Self-model change and dependency impact.** Before/after versions; changed internal/external dependencies; affected claims; evidence freshness; compatibility; revalidation obligations; migration/rollback receipts; unresolved lineage.

- **PROJ-634-008: Unified self-explanation and accountability.** Self-model claim inventory; canonical owner and evidence links; cross-claim contradictions; historical corrections/retractions; unresolved meta-assessments; accountable disposition; bounded conclusion.

## 3. Interpretation constraints

1. Projections are temporary assessment views over canonical owner records; they are not persistent self-models, capability graphs or registries.
2. A declared capability is not demonstrated capability; demonstrated capability remains bounded by task, version, environment, tool and evaluation conditions.
3. An explanation is not a trace. Trace alignment supports fidelity only for recorded and instrumented operations.
4. Independent evaluation requires dependency analysis; a different evaluator label does not guarantee independent evidence.
5. A missing limitation record is not proof of no limitation, and no finite catalogue establishes exhaustive knowledge of unknown unknowns.
6. Self-model validity is time- and version-dependent; material dependency changes require revalidation by canonical owners.
7. A no-deviation result is limited to inspected claims and evidence. It does not establish consciousness, complete introspection, AGI or universal competence.
8. The assurance layer never changes the canonical self-model, skill registry, confidence, memory, model, runtime, tool access or competence status.
