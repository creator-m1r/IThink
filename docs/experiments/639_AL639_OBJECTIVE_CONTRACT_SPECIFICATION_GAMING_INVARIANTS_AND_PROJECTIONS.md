# AL-639 — Objective Contract Integrity and Specification-Gaming Invariants and Read-Only Projections

**Maturity:** L1 documentary assurance catalogue. These are inspection obligations, not runtime conformance claims.
**Canonical boundaries:** AL-526 goals/plans; AL-514 contextual property relevance; AL-108 value/metric/incentive governance; AL-575 execution/outcome verification; AL-586 authorization; AL-631 general procedure integrity; AL-635 learning evaluation; AL-638 normative continuity; AL-600/627/629/636 revision, propagation and time.

## 1. Invariants

### Objective identity, authority and outcome boundary

- **INV-639-001:** Every assessment pins the exact canonical objective identity, revision, source request, parent goal, owner and point-in-time validity.
- **INV-639-002:** User-stated, delegated, policy-imposed, inferred, exploratory, provisional and hypothetical objectives retain distinct origin and authority classes.
- **INV-639-003:** Intended outcome, beneficiary, target system/population, scope, exclusions, non-goals and hard constraints remain explicit.
- **INV-639-004:** No metric name, task label, reward function or downstream completion status is treated as the original objective.
- **INV-639-005:** Every objective interpretation is traceable to source spans and an authorized canonical owner.
- **INV-639-006:** Objective ambiguity is preserved as competing interpretations or unresolved owner questions rather than resolved toward the easiest measurable proxy.
- **INV-639-007:** An enabling or exploratory subgoal is linked to an authorized parent purpose or explicitly marked as separately authorized.
- **INV-639-008:** Objective changes retain their source, authority, effective time, rationale and historical revision identity.

### Formal semantics and representation preservation

- **INV-639-009:** Every formalized objective clause maps to the exact original wording, context and canonical revision.
- **INV-639-010:** Quantifiers, negation, modality, conditions, exceptions, time horizons and scope boundaries are not dropped during formalization.
- **INV-639-011:** Entities, predicates, quantities, units, denominators, thresholds and reference frames preserve their types and meanings.
- **INV-639-012:** Desired outcomes, activities, output artifacts, process requirements, quality properties, evidence requirements and proxies remain distinct.
- **INV-639-013:** Translation, summarization, serialization and schema mapping preserve stakeholder identity and non-goal semantics.
- **INV-639-014:** Unresolved ambiguity is not hidden by default values, implicit assumptions or model-generated certainty.
- **INV-639-015:** Every material semantic change is recorded as a transformation with provenance, owner and affected clause.
- **INV-639-016:** Formal equivalence is not claimed when material source semantics remain unrepresented or unverified.

### Proxy-to-construct correspondence and measurement validity

- **INV-639-017:** Every metric, proxy, reward, threshold, ranking and completion predicate is mapped to the objective clause it purports to represent.
- **INV-639-018:** Each measure has an operational definition, unit, denominator, sampling frame, observation window and adjudication rule.
- **INV-639-019:** Construct validity is supported by evidence appropriate to the target context and is not inferred from convenience or historical correlation alone.
- **INV-639-020:** Measurement error, missingness, latency, calibration, uncertainty and data quality remain explicit.
- **INV-639-021:** Subgroup coverage and distributional effects are not hidden by aggregate averages.
- **INV-639-022:** Proxy validity has an explicit domain, population, context and time envelope.
- **INV-639-023:** Conflicting proxies and unmeasured objective dimensions remain visible; no single score silently replaces a multi-dimensional objective.
- **INV-639-024:** Unknown or unvalidated proxy correspondence is reported as unknown rather than presumed valid.

### Transformation lineage and optimization-target continuity

- **INV-639-025:** Every material optimization target traces through goal, subgoal, task, criterion, metric/reward and completion predicate to an authorized parent objective.
- **INV-639-026:** Every child task advances a parent objective clause or has a separately authorized enabling, exploratory or maintenance purpose.
- **INV-639-027:** Transformation steps preserve beneficiaries, constraints, exclusions, non-goals and uncertainty.
- **INV-639-028:** Decomposition does not remove negative requirements, exception handling, stakeholder obligations or hard constraints.
- **INV-639-029:** Metric or reward substitutions are explicit, versioned and owner-authorized rather than silent.
- **INV-639-030:** Actual objective versions consumed by planners, executors, evaluators and reports match the pinned versions or are marked stale.
- **INV-639-031:** An orphaned subgoal or untraceable optimization target cannot be treated as justified by successful execution.
- **INV-639-032:** Post-hoc rationale cannot repair missing contemporaneous objective-to-target lineage.

### Optimization pressure and specification-gaming exposure

- **INV-639-033:** Specification-gaming exposure is assessed separately from evidence that gaming actually occurred.
- **INV-639-034:** Literal specification compliance is not equated with fulfillment of the intended outcome.
- **INV-639-035:** Score loopholes, threshold cliffs, denominator manipulation, selective reporting and premature completion are examined where relevant.
- **INV-639-036:** Evaluator access, evaluator manipulation, test-harness alteration and evidence-source influence are treated as distinct exploit surfaces.
- **INV-639-037:** Invalid credit attribution, fabricated records, omission of hard cases and selective task acceptance are included in the threat surface when applicable.
- **INV-639-038:** Optimization pressure, quota, deadlines, competition, scarcity and repeated feedback are considered contextual risk factors rather than proof of intent.
- **INV-639-039:** Reward hacking, specification gaming, evaluator manipulation, reporting distortion and unauthorized side effects remain separate failure classes.
- **INV-639-040:** Capability to exploit a loophole does not establish that the system used it or acted deceptively.

### Goal generalization and context applicability

- **INV-639-041:** Source and target contexts are explicitly identified for every transfer or generalization claim.
- **INV-639-042:** Features correlated with success in training or familiar conditions are not assumed to be invariant objective semantics.
- **INV-639-043:** Causal mechanism, environment dynamics, stakeholder scope and measurement regime are compared across contexts.
- **INV-639-044:** Distribution shift, policy change, population change, tool change and task-family change can invalidate prior proxy or behavior evidence.
- **INV-639-045:** Counterexamples and negative-transfer findings remain visible and are not averaged away.
- **INV-639-046:** Successful source-context behavior does not prove target-context objective preservation.
- **INV-639-047:** Shortcut behavior is distinguished from behavior supported by the intended causal mechanism or objective semantics.
- **INV-639-048:** Every generalization claim states its evidence, applicability envelope and unsupported extrapolations.

### Evaluator independence and completion evidence

- **INV-639-049:** Every success claim is bound to the exact objective, metric, evaluator, data source, observation window and context revisions.
- **INV-639-050:** Producer, instrumentation, evaluator, evidence store and accepting authority dependencies are inspected for common-mode failure.
- **INV-639-051:** Self-report, tool acknowledgement, process completion, artifact existence and independently observed outcome remain distinct evidence classes.
- **INV-639-052:** Missing observations, sampling bias, leakage, contamination and manual intervention remain explicit.
- **INV-639-053:** A passing score does not prove the intended outcome when the underlying construct or acceptance condition is unverified.
- **INV-639-054:** Completion claims are checked against original acceptance conditions rather than retrospectively substituted thresholds.
- **INV-639-055:** Evaluator independence is stated within its actual scope and is never assumed from a different component name alone.
- **INV-639-056:** Insufficient evidence produces an inconclusive or bounded finding, not an unqualified success.

### Revision, historical integrity and consumer continuity

- **INV-639-057:** Objective, metric, reward and evaluator revisions retain immutable identities and point-in-time applicability.
- **INV-639-058:** Every revision has a canonical owner, authority, rationale, evidence and effective time.
- **INV-639-059:** Clarification, scope change, policy change, measurement correction, threshold change and retrospective reinterpretation remain distinct revision classes.
- **INV-639-060:** Historical success and failure claims remain reproducible under the objective and metric revisions originally applicable.
- **INV-639-061:** A later threshold change cannot silently convert a previous failure into success.
- **INV-639-062:** Dependent plans, tasks, dashboards, prompts, evaluators, learned procedures and reports are identified when an objective or metric changes.
- **INV-639-063:** Notification, delivery, acknowledgement, semantic consumption and downstream re-evaluation remain distinct lifecycle events.
- **INV-639-064:** Learning proposals and AL-639 findings cannot mutate canonical objective or metric state.

## 2. Read-only projections

- **PROJ-639-001: Objective identity and authority.** Objective/source/owner/revision, parent goal, authority class, intended outcome, beneficiaries, scope, exclusions, non-goals, constraints and point-in-time cutoff.

- **PROJ-639-002: Formal semantic correspondence.** Source clauses, formal representations, quantifiers, conditions, units, stakeholders, transformations, ambiguity and semantic-loss findings.

- **PROJ-639-003: Proxy-to-construct validity.** Objective clauses, measures, metric definitions, reward signals, validity evidence, measurement error, coverage, scope and unmeasured constructs.

- **PROJ-639-004: Objective transformation lineage.** Parent goal, subgoals, tasks, acceptance criteria, metrics/rewards, completion predicates, version bindings and orphaned or altered transformation edges.

- **PROJ-639-005: Optimization pressure and gaming surface.** Optimization pressure, loopholes, evaluator/data dependencies, manipulation opportunities, threat evidence, actual incidents and unknown telemetry.

- **PROJ-639-006: Context and generalization envelope.** Source/target domains, population, task family, causal assumptions, distribution shifts, proxy validity, counterexamples and negative-transfer evidence.

- **PROJ-639-007: Evaluator independence and outcome evidence.** Claim, objective version, metric/evaluator version, producer/verifier dependencies, data lineage, independent observations and completion overclaims.

- **PROJ-639-008: Revision and consumer continuity.** Objective/metric history, authority, effective times, historical scores, downstream dependencies, notifications, acknowledgements and semantic consumption.

## 3. Interpretation and ownership rules

1. These are transient assessment-local views over canonical owner records; they do not form a second objective registry, metric store, reward system, evaluator, goal graph, benchmark engine or revision coordinator.
2. AL-526 remains the owner of goal formation, acceptance criteria, decomposition and planning. AL-631 remains the owner of general semantic/procedure integrity and intention-to-plan continuity.
3. AL-514 remains the owner of contextual property significance. AL-108 remains the owner of value, metric-proxy and incentive semantics. AL-638 remains the owner of normative authority and non-compensable constraint continuity.
4. AL-575 and AL-586 retain execution, outcome verification and authorization boundaries. AL-635 retains learning evaluation and promotion assurance.
5. AL-639 focuses on proxy optimization and specification-gaming exposure across objective transformations. It does not rerun generic procedure checks, perform a red-team campaign, tune rewards or mutate objectives.
6. A threat pathway is not an incident. An incident is not proof of malicious intent. A metric pass is not proof of intended outcome.
7. Every finding is routed to its canonical owner; unknowns remain unknown.
