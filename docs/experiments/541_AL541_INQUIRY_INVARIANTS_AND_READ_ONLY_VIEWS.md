# AL-AR04-541 — Inquiry Invariants and Read-only Views

**Статус:** L1 design contracts; not runtime-enforced.

## Invariants

- **INV-541-001** [Inquiry identity and scope] Every inquiry has a stable task identifier.
- **INV-541-002** [Inquiry identity and scope] The original user question is preserved.
- **INV-541-003** [Inquiry identity and scope] Derived questions link to the original question.
- **INV-541-004** [Inquiry identity and scope] Every inquiry has an explicit owner and intended use.
- **INV-541-005** [Inquiry identity and scope] Every inquiry has a declared domain, temporal scope and system boundary.
- **INV-541-006** [Inquiry identity and scope] Every inquiry has success or sufficiency criteria.
- **INV-541-007** [Inquiry identity and scope] Every inquiry records constraints, prohibitions and resource budget.
- **INV-541-008** [Inquiry identity and scope] Every inquiry records stopping conditions.
- **INV-541-009** [Inquiry identity and scope] Every inquiry links to its parent goal or task.
- **INV-541-010** [Inquiry identity and scope] Question normalization cannot silently change intent.
- **INV-541-011** [Inquiry identity and scope] Ambiguity is surfaced rather than guessed.
- **INV-541-012** [Inquiry identity and scope] Information need links to affected claims or premises.
- **INV-541-013** [Inquiry identity and scope] Absence from one index is not proof of knowledge absence.
- **INV-541-014** [Inquiry identity and scope] Retrieval is performed before declaring a knowledge gap.
- **INV-541-015** [Inquiry identity and scope] Information need has a typed uncertainty source.
- **INV-541-016** [Inquiry identity and scope] Information need records consequence if unresolved.
- **INV-541-017** [Inquiry identity and scope] Information need records required evidence class.
- **INV-541-018** [Inquiry identity and scope] Information need records urgency and risk.
- **INV-541-019** [Inquiry identity and scope] Inquiry artifacts are versioned.
- **INV-541-020** [Inquiry identity and scope] Inquiry artifact references canonical owners.
- **INV-541-021** [Inquiry identity and scope] No parallel inquiry memory is created.
- **INV-541-022** [Inquiry identity and scope] No second ontology is introduced.
- **INV-541-023** [Inquiry identity and scope] No independent inquiry identity is created.
- **INV-541-024** [Inquiry identity and scope] Task-specific assumptions are not globalized.
- **INV-541-025** [Inquiry identity and scope] Inquiry closure records unresolved questions.
- **INV-541-026** [Information value and action selection] Candidate action answers a declared question.
- **INV-541-027** [Information value and action selection] Candidate action has a predicted observable outcome.
- **INV-541-028** [Information value and action selection] Candidate action declares evidence type, cost, delay and risk.
- **INV-541-029** [Information value and action selection] Candidate action declares reversibility and required authority.
- **INV-541-030** [Information value and action selection] Candidate action declares dependencies and failure modes.
- **INV-541-031** [Information value and action selection] EIG is used only with a defined probabilistic model.
- **INV-541-032** [Information value and action selection] EIG identifies hypotheses/parameters and data explicitly.
- **INV-541-033** [Information value and action selection] Likelihood assumptions are recorded for EIG.
- **INV-541-034** [Information value and action selection] Prior assumptions are recorded for EIG.
- **INV-541-035** [Information value and action selection] Observation model is recorded for EIG.
- **INV-541-036** [Information value and action selection] EVSI is distinct from EIG.
- **INV-541-037** [Information value and action selection] Decision utility is explicit before EVSI use.
- **INV-541-038** [Information value and action selection] Qualitative ranking is used when numeric model is unjustified.
- **INV-541-039** [Information value and action selection] No fabricated precision is presented.
- **INV-541-040** [Information value and action selection] Information quantity is not equated with information value.
- **INV-541-041** [Information value and action selection] Evidence independence is assessed.
- **INV-541-042** [Information value and action selection] Repeated copies of one source do not increase independence.
- **INV-541-043** [Information value and action selection] Discriminative power is evaluated across hypotheses.
- **INV-541-044** [Information value and action selection] Cost/risk constraints can override information gain.
- **INV-541-045** [Information value and action selection] Rejected candidate actions and rationale are retained.
- **INV-541-046** [Information value and action selection] Action ranking criteria are visible.
- **INV-541-047** [Information value and action selection] The target decision is explicit where decision value is computed.
- **INV-541-048** [Information value and action selection] EIG parameter information is not assumed to improve predictions.
- **INV-541-049** [Information value and action selection] Predictive information is evaluated when downstream prediction is the goal.
- **INV-541-050** [Information value and action selection] No scalar score hides safety or authority constraints.
- **INV-541-051** [Experiment design and validity] Research question is operationalized before execution.
- **INV-541-052** [Experiment design and validity] Hypotheses are declared before outcome inspection where feasible.
- **INV-541-053** [Experiment design and validity] Primary outcome is defined.
- **INV-541-054** [Experiment design and validity] Secondary outcomes are distinguished.
- **INV-541-055** [Experiment design and validity] Experimental unit and population are defined.
- **INV-541-056** [Experiment design and validity] Inclusion and exclusion criteria are recorded.
- **INV-541-057** [Experiment design and validity] Sampling method is recorded.
- **INV-541-058** [Experiment design and validity] Allocation method is recorded where relevant.
- **INV-541-059** [Experiment design and validity] Randomization is used or absence justified where relevant.
- **INV-541-060** [Experiment design and validity] Blinding is used or absence justified where relevant.
- **INV-541-061** [Experiment design and validity] Control/baseline conditions are defined where relevant.
- **INV-541-062** [Experiment design and validity] Independent and dependent variables are defined.
- **INV-541-063** [Experiment design and validity] Confounders and selection bias are considered.
- **INV-541-064** [Experiment design and validity] Construct and measurement validity are considered.
- **INV-541-065** [Experiment design and validity] Instrument calibration is recorded.
- **INV-541-066** [Experiment design and validity] Resolution, precision and error model are recorded where feasible.
- **INV-541-067** [Experiment design and validity] Sample size rationale is recorded where applicable.
- **INV-541-068** [Experiment design and validity] Power analysis assumptions are recorded where applicable.
- **INV-541-069** [Experiment design and validity] Analysis plan is fixed before execution where feasible.
- **INV-541-070** [Experiment design and validity] Multiplicity is considered where relevant.
- **INV-541-071** [Experiment design and validity] Missing-data handling is declared.
- **INV-541-072** [Experiment design and validity] Stopping rules are declared before execution where feasible.
- **INV-541-073** [Experiment design and validity] Protocol version is immutable for a run.
- **INV-541-074** [Experiment design and validity] Negative, null and inconclusive outcomes are distinct.
- **INV-541-075** [Experiment design and validity] Reproducibility inputs are preserved.
- **INV-541-076** [Execution, safety and authorization] Plan is distinct from execution.
- **INV-541-077** [Execution, safety and authorization] Authorization is distinct from scheduling.
- **INV-541-078** [Execution, safety and authorization] Scheduling is distinct from running.
- **INV-541-079** [Execution, safety and authorization] Running is distinct from completed.
- **INV-541-080** [Execution, safety and authorization] Only authorized owner executes controlled action.
- **INV-541-081** [Execution, safety and authorization] External actions require applicable authorization.
- **INV-541-082** [Execution, safety and authorization] Physical-world actions require safety review.
- **INV-541-083** [Execution, safety and authorization] Human-participant research follows applicable ethics and consent requirements.
- **INV-541-084** [Execution, safety and authorization] Privacy and data minimization are enforced.
- **INV-541-085** [Execution, safety and authorization] Read-only action is distinguished from state-changing action.
- **INV-541-086** [Execution, safety and authorization] Irreversible action requires elevated review.
- **INV-541-087** [Execution, safety and authorization] Emergency stop conditions are defined for risky execution.
- **INV-541-088** [Execution, safety and authorization] Execution owner and environment are recorded.
- **INV-541-089** [Execution, safety and authorization] Protocol version is recorded.
- **INV-541-090** [Execution, safety and authorization] Execution deviations are recorded.
- **INV-541-091** [Execution, safety and authorization] Failed execution is not interpreted as negative scientific result.
- **INV-541-092** [Execution, safety and authorization] Cancelled execution is not interpreted as null result.
- **INV-541-093** [Execution, safety and authorization] Inconclusive outcome is distinct from negative outcome.
- **INV-541-094** [Execution, safety and authorization] Resource exhaustion is recorded.
- **INV-541-095** [Execution, safety and authorization] Execution state transitions are versioned.
- **INV-541-096** [Execution, safety and authorization] No action is claimed completed without execution record.
- **INV-541-097** [Execution, safety and authorization] No unauthorized tool or device access is assumed.
- **INV-541-098** [Execution, safety and authorization] Risk can block an otherwise informative action.
- **INV-541-099** [Execution, safety and authorization] Abstention is a valid outcome.
- **INV-541-100** [Execution, safety and authorization] No planning artifact authorizes execution by itself.
- **INV-541-101** [Active learning and sample selection] Active-learning strategy is named.
- **INV-541-102** [Active learning and sample selection] Selection objective is explicit.
- **INV-541-103** [Active learning and sample selection] Uncertainty sampling assumptions are documented.
- **INV-541-104** [Active learning and sample selection] Disagreement sampling identifies model versions.
- **INV-541-105** [Active learning and sample selection] Expected model change is not treated as guaranteed utility.
- **INV-541-106** [Active learning and sample selection] Diversity selection defines representation and distance assumptions.
- **INV-541-107** [Active learning and sample selection] Density weighting declares distribution assumptions.
- **INV-541-108** [Active learning and sample selection] Rare-event sampling declares target event definition.
- **INV-541-109** [Active learning and sample selection] Boundary-case sampling declares boundary model.
- **INV-541-110** [Active learning and sample selection] Cost-sensitive selection records label cost.
- **INV-541-111** [Active learning and sample selection] Label provenance and disagreement are recorded.
- **INV-541-112** [Active learning and sample selection] Label quality is evaluated.
- **INV-541-113** [Active learning and sample selection] Selection bias is considered.
- **INV-541-114** [Active learning and sample selection] Selected pool is distinguished from evaluation pool.
- **INV-541-115** [Active learning and sample selection] Evaluation set is protected from adaptive leakage.
- **INV-541-116** [Active learning and sample selection] Distribution shift is monitored.
- **INV-541-117** [Active learning and sample selection] Coverage is measured across relevant subgroups/domains.
- **INV-541-118** [Active learning and sample selection] Active selection does not imply representative sampling.
- **INV-541-119** [Active learning and sample selection] Unselected data are not treated as negative labels.
- **INV-541-120** [Active learning and sample selection] Model training changes require separate AL-528 governance.
- **INV-541-121** [Active learning and sample selection] Active learning cannot modify canonical memory directly.
- **INV-541-122** [Active learning and sample selection] Sampling strategy version is recorded.
- **INV-541-123** [Active learning and sample selection] Performance claims use independent evaluation protocol.
- **INV-541-124** [Active learning and sample selection] Selection rationale is auditable.
- **INV-541-125** [Active learning and sample selection] Adaptive querying does not contaminate final test labels.
- **INV-541-126** [Evidence quality and learning from outcomes] Raw observation is preserved or referenced.
- **INV-541-127** [Evidence quality and learning from outcomes] Observation timestamp and conditions are recorded.
- **INV-541-128** [Evidence quality and learning from outcomes] Measurement instrument is identified where applicable.
- **INV-541-129** [Evidence quality and learning from outcomes] Data integrity is checked.
- **INV-541-130** [Evidence quality and learning from outcomes] Evidence provenance is checked by AL-512/513.
- **INV-541-131** [Evidence quality and learning from outcomes] Result is separated from interpretation.
- **INV-541-132** [Evidence quality and learning from outcomes] Model prediction is preserved before outcome where possible.
- **INV-541-133** [Evidence quality and learning from outcomes] Prediction error requires a defined target and observation.
- **INV-541-134** [Evidence quality and learning from outcomes] Surprise is not automatically a new fact.
- **INV-541-135** [Evidence quality and learning from outcomes] Measurement failure is distinguished from model failure.
- **INV-541-136** [Evidence quality and learning from outcomes] Protocol deviation is distinguished from null result.
- **INV-541-137** [Evidence quality and learning from outcomes] Environment drift is considered.
- **INV-541-138** [Evidence quality and learning from outcomes] Question misspecification is considered.
- **INV-541-139** [Evidence quality and learning from outcomes] Data leakage is investigated where relevant.
- **INV-541-140** [Evidence quality and learning from outcomes] Anomaly is not silently discarded.
- **INV-541-141** [Evidence quality and learning from outcomes] Negative results are retained.
- **INV-541-142** [Evidence quality and learning from outcomes] Null results are retained.
- **INV-541-143** [Evidence quality and learning from outcomes] Inconclusive results are retained.
- **INV-541-144** [Evidence quality and learning from outcomes] Evidence independence is reassessed after collection.
- **INV-541-145** [Evidence quality and learning from outcomes] Uncertainty is updated through AL-535/540.
- **INV-541-146** [Evidence quality and learning from outcomes] Learning candidate is routed through AL-528.
- **INV-541-147** [Evidence quality and learning from outcomes] Knowledge revision is routed through AL-538.
- **INV-541-148** [Evidence quality and learning from outcomes] No automatic self-rewrite occurs.
- **INV-541-149** [Evidence quality and learning from outcomes] No planned experiment is reported as performed.
- **INV-541-150** [Evidence quality and learning from outcomes] Evidence is not promoted solely because it is surprising.
- **INV-541-151** [Stopping, revision and governance] Stopping criteria are declared before execution where feasible.
- **INV-541-152** [Stopping, revision and governance] Stopping reason is recorded.
- **INV-541-153** [Stopping, revision and governance] Resolved is distinguished from sufficiently supported for decision.
- **INV-541-154** [Stopping, revision and governance] Unresolved is distinct from inconclusive.
- **INV-541-155** [Stopping, revision and governance] Blocked is distinct from failed.
- **INV-541-156** [Stopping, revision and governance] Unsafe to proceed is an explicit terminal status.
- **INV-541-157** [Stopping, revision and governance] Budget exhausted is explicit.
- **INV-541-158** [Stopping, revision and governance] Marginal information value is assessed where possible.
- **INV-541-159** [Stopping, revision and governance] Further action must remain relevant to original goal.
- **INV-541-160** [Stopping, revision and governance] New evidence triggers dependency impact analysis.
- **INV-541-161** [Stopping, revision and governance] Inquiry artifact revision preserves history.
- **INV-541-162** [Stopping, revision and governance] Changed protocol creates a new version.
- **INV-541-163** [Stopping, revision and governance] Source revocation propagates to derived inquiry artifacts.
- **INV-541-164** [Stopping, revision and governance] Access restrictions apply to raw and derived data.
- **INV-541-165** [Stopping, revision and governance] Sensitive outputs are minimized.
- **INV-541-166** [Stopping, revision and governance] Audit metadata is retained under policy.
- **INV-541-167** [Stopping, revision and governance] Human authority is respected.
- **INV-541-168** [Stopping, revision and governance] External effects are not hidden in a score.
- **INV-541-169** [Stopping, revision and governance] No self-modification is implied.
- **INV-541-170** [Stopping, revision and governance] No parallel ontology or World Model is created.
- **INV-541-171** [Stopping, revision and governance] No CI workflow is added by specification.
- **INV-541-172** [Stopping, revision and governance] No SQL migration is implied.
- **INV-541-173** [Stopping, revision and governance] No runtime execution is claimed by documentary design.
- **INV-541-174** [Stopping, revision and governance] All unexecuted validation scenarios remain NOT_STARTED.
- **INV-541-175** [Stopping, revision and governance] No AGI or consciousness claim follows from active learning.

## Read-only views

| View | Назначение и поля |
|---|---|
| inquiry_task_view | task, owner, original_question, goal, scope, constraints |
| information_need_view | need, linked_claims, uncertainty_type, consequence, urgency |
| inquiry_question_view | question, operationalization, observable_outcomes, scope |
| candidate_action_view | action, evidence_type, cost, delay, risk, reversibility |
| information_value_view | EIG/EVSI assumptions, qualitative value, decision relevance |
| hypothesis_discrimination_view | alternatives, predicted outcomes, discriminative power |
| experiment_design_view | estimand, population, variables, controls, sample rationale |
| protocol_registry_view | protocol version, analysis plan, stopping and acceptance criteria |
| authorization_view | action, authority, approval, scope, expiry |
| execution_monitor_view | state, owner, environment, deviations, stop reason |
| observation_quality_view | raw refs, instrument, calibration, provenance, quality |
| active_learning_selection_view | strategy, selected samples, coverage, selection bias |
| prediction_error_view | forecast, outcome, error type, attribution status |
| inquiry_revision_view | prior version, new evidence, dependent claims, next questions |
| inquiry_audit_view | cost, risk, permissions, access, resource use, terminal status |
