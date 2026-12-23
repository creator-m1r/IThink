# AL-AR04-540 — Reasoning Invariants and Read-only Views

**Статус:** L1 design contracts; not runtime-enforced.

## Invariants

- **INV-540-001** [Task and evidence integrity] Every reasoning task has a stable identifier and owner.
- **INV-540-002** [Task and evidence integrity] The original question is preserved unchanged.
- **INV-540-003** [Task and evidence integrity] Task decomposition does not silently alter user intent.
- **INV-540-004** [Task and evidence integrity] Evidence snapshot time is recorded.
- **INV-540-005** [Task and evidence integrity] Evidence source version is recorded where available.
- **INV-540-006** [Task and evidence integrity] Every premise has an epistemic type.
- **INV-540-007** [Task and evidence integrity] Observation is distinguished from interpretation.
- **INV-540-008** [Task and evidence integrity] Measurement is distinguished from model output.
- **INV-540-009** [Task and evidence integrity] Testimony is distinguished from direct observation.
- **INV-540-010** [Task and evidence integrity] Definition is distinguished from empirical claim.
- **INV-540-011** [Task and evidence integrity] Assumption is explicitly labeled.
- **INV-540-012** [Task and evidence integrity] Unknown is not silently converted into false or true.
- **INV-540-013** [Task and evidence integrity] Every premise retains provenance.
- **INV-540-014** [Task and evidence integrity] Every premise retains temporal scope.
- **INV-540-015** [Task and evidence integrity] Every premise retains domain scope.
- **INV-540-016** [Task and evidence integrity] Every premise retains method and condition metadata where available.
- **INV-540-017** [Task and evidence integrity] Evidence access policy is checked before use.
- **INV-540-018** [Task and evidence integrity] Evidence purpose limitation is preserved.
- **INV-540-019** [Task and evidence integrity] Derived evidence links to its source lineage.
- **INV-540-020** [Task and evidence integrity] Duplicate citations are not independent corroboration.
- **INV-540-021** [Task and evidence integrity] A retrieval result is not automatically accepted as evidence.
- **INV-540-022** [Task and evidence integrity] A generated summary is not independent evidence of its source.
- **INV-540-023** [Task and evidence integrity] Evidence snapshot is immutable for a published reasoning version.
- **INV-540-024** [Task and evidence integrity] New evidence creates a new reasoning revision.
- **INV-540-025** [Task and evidence integrity] Reasoning cannot mutate source evidence.
- **INV-540-026** [Argument structure and traceability] Every conclusion links to direct premises.
- **INV-540-027** [Argument structure and traceability] Every intermediate claim links to its premises.
- **INV-540-028** [Argument structure and traceability] Every inference step declares its rule or mode.
- **INV-540-029** [Argument structure and traceability] Every inference step records assumptions.
- **INV-540-030** [Argument structure and traceability] Every inference step records relevant defeaters.
- **INV-540-031** [Argument structure and traceability] Argument graph dependencies are acyclic or cycles are explicitly modeled.
- **INV-540-032** [Argument structure and traceability] A cyclic justification cannot masquerade as independent support.
- **INV-540-033** [Argument structure and traceability] Transitive dependencies can be reconstructed.
- **INV-540-034** [Argument structure and traceability] Premise versions are retained in the artifact.
- **INV-540-035** [Argument structure and traceability] Rule versions are retained in the artifact.
- **INV-540-036** [Argument structure and traceability] Model versions are retained in the artifact.
- **INV-540-037** [Argument structure and traceability] Argument nodes have stable local identifiers.
- **INV-540-038** [Argument structure and traceability] Local identifiers do not create canonical entities.
- **INV-540-039** [Argument structure and traceability] Argument edges have typed semantics.
- **INV-540-040** [Argument structure and traceability] Support and attack edges are distinguished.
- **INV-540-041** [Argument structure and traceability] A claim is not its warrant.
- **INV-540-042** [Argument structure and traceability] A warrant is not its evidence.
- **INV-540-043** [Argument structure and traceability] A conclusion cannot omit critical intermediate claims.
- **INV-540-044** [Argument structure and traceability] Summaries link to the full argument artifact.
- **INV-540-045** [Argument structure and traceability] Argument graph changes create a new version.
- **INV-540-046** [Argument structure and traceability] Old conclusions remain historically addressable subject to policy.
- **INV-540-047** [Argument structure and traceability] Revision events identify changed premises or rules.
- **INV-540-048** [Argument structure and traceability] Dependency invalidation is explicit.
- **INV-540-049** [Argument structure and traceability] The explanation matches the recorded argument graph.
- **INV-540-050** [Argument structure and traceability] No hidden parallel knowledge base is introduced.
- **INV-540-051** [Inference mode correctness] Deduction is labeled separately from induction.
- **INV-540-052** [Inference mode correctness] Induction is labeled separately from abduction.
- **INV-540-053** [Inference mode correctness] Abduction is labeled separately from deduction.
- **INV-540-054** [Inference mode correctness] Causal inference is labeled distinctly from correlation.
- **INV-540-055** [Inference mode correctness] Analogy is labeled distinctly from identity.
- **INV-540-056** [Inference mode correctness] Model-based output is labeled as model-based.
- **INV-540-057** [Inference mode correctness] Mixed-mode arguments label each material step.
- **INV-540-058** [Inference mode correctness] Deductive validity does not imply premise truth.
- **INV-540-059** [Inference mode correctness] Inductive conclusions state population and scope.
- **INV-540-060** [Inference mode correctness] Inductive conclusions disclose sample limitations.
- **INV-540-061** [Inference mode correctness] Abductive conclusions remain hypotheses absent stronger warrant.
- **INV-540-062** [Inference mode correctness] Alternative abductive explanations are considered.
- **INV-540-063** [Inference mode correctness] Best-explanation ranking does not establish truth by itself.
- **INV-540-064** [Inference mode correctness] Causal claims require temporal ordering assumptions.
- **INV-540-065** [Inference mode correctness] Causal claims disclose confounder considerations.
- **INV-540-066** [Inference mode correctness] Causal identifiability is evaluated or marked unknown.
- **INV-540-067** [Inference mode correctness] Counterfactual claims disclose model assumptions.
- **INV-540-068** [Inference mode correctness] Analogy transfer checks structural mapping.
- **INV-540-069** [Inference mode correctness] Analogy transfer lists material differences.
- **INV-540-070** [Inference mode correctness] Constraint propagation records constraint origin.
- **INV-540-071** [Inference mode correctness] Normative claims disclose value premises.
- **INV-540-072** [Inference mode correctness] Predictions are not labeled observations.
- **INV-540-073** [Inference mode correctness] Explanations are not confused with forecasts.
- **INV-540-074** [Inference mode correctness] No inference mode is silently upgraded to a stronger mode.
- **INV-540-075** [Logical and semantic validity] Inference rules are applicable to the premise types.
- **INV-540-076** [Logical and semantic validity] Quantifier scope is preserved.
- **INV-540-077** [Logical and semantic validity] Negation is preserved.
- **INV-540-078** [Logical and semantic validity] Modal terms are preserved.
- **INV-540-079** [Logical and semantic validity] Necessary and sufficient conditions are distinguished.
- **INV-540-080** [Logical and semantic validity] Contrapositive use is valid where applied.
- **INV-540-081** [Logical and semantic validity] Necessary condition is not mistaken for sufficient condition.
- **INV-540-082** [Logical and semantic validity] Sufficient condition is not mistaken for necessary condition.
- **INV-540-083** [Logical and semantic validity] Category errors are detected where possible.
- **INV-540-084** [Logical and semantic validity] Entity identity assumptions are checked.
- **INV-540-085** [Logical and semantic validity] Term definitions are versioned or scoped.
- **INV-540-086** [Logical and semantic validity] Ambiguous terms remain ambiguous until resolved.
- **INV-540-087** [Logical and semantic validity] Unit conversions preserve dimensions.
- **INV-540-088** [Logical and semantic validity] Coordinate transforms preserve reference frames.
- **INV-540-089** [Logical and semantic validity] Time-zone and time-scale assumptions are explicit.
- **INV-540-090** [Logical and semantic validity] Comparisons use compatible definitions.
- **INV-540-091** [Logical and semantic validity] Contradictory premises are not silently conjoined.
- **INV-540-092** [Logical and semantic validity] Hidden assumptions are surfaced.
- **INV-540-093** [Logical and semantic validity] Circular reasoning is detected.
- **INV-540-094** [Logical and semantic validity] Equivocation across premises is detected.
- **INV-540-095** [Logical and semantic validity] Scope shifts are detected.
- **INV-540-096** [Logical and semantic validity] Unsupported universal quantifiers are rejected or qualified.
- **INV-540-097** [Logical and semantic validity] Negative evidence is not omitted from argument review.
- **INV-540-098** [Logical and semantic validity] A valid form with false premises is not called a sound argument.
- **INV-540-099** [Logical and semantic validity] Logical checks record which checks were not performed.
- **INV-540-100** [Induction and statistical validity] Sample definition is recorded.
- **INV-540-101** [Induction and statistical validity] Sampling method is recorded where known.
- **INV-540-102** [Induction and statistical validity] Selection bias is considered.
- **INV-540-103** [Induction and statistical validity] Missing data mechanism is considered.
- **INV-540-104** [Induction and statistical validity] Dependence among observations is considered.
- **INV-540-105** [Induction and statistical validity] Repeated measures are not treated as independent without justification.
- **INV-540-106** [Induction and statistical validity] Sample size is disclosed where relevant.
- **INV-540-107** [Induction and statistical validity] Population generalization is explicit.
- **INV-540-108** [Induction and statistical validity] External validity is assessed or qualified.
- **INV-540-109** [Induction and statistical validity] Multiple comparisons are considered where relevant.
- **INV-540-110** [Induction and statistical validity] Measurement error is considered.
- **INV-540-111** [Induction and statistical validity] Uncertainty intervals retain their semantics.
- **INV-540-112** [Induction and statistical validity] P-values are not interpreted as posterior probability.
- **INV-540-113** [Induction and statistical validity] Statistical significance is not equated with practical importance.
- **INV-540-114** [Induction and statistical validity] Effect size is reported where appropriate.
- **INV-540-115** [Induction and statistical validity] Model assumptions are checked or disclosed.
- **INV-540-116** [Induction and statistical validity] Outliers are not silently removed.
- **INV-540-117** [Induction and statistical validity] Subgroup effects are not generalized without support.
- **INV-540-118** [Induction and statistical validity] Replication is distinguished from duplicated reporting.
- **INV-540-119** [Induction and statistical validity] Meta-analytic dependence is considered.
- **INV-540-120** [Induction and statistical validity] Publication bias is considered where relevant.
- **INV-540-121** [Induction and statistical validity] Inductive confidence is not increased solely by repetition of same data.
- **INV-540-122** [Induction and statistical validity] No universal law is inferred from a narrow sample without qualification.
- **INV-540-123** [Induction and statistical validity] Statistical calibration is evaluated against suitable data.
- **INV-540-124** [Induction and statistical validity] Unperformed statistical checks are labeled not performed.
- **INV-540-125** [Abduction and explanatory comparison] Multiple plausible hypotheses are generated where feasible.
- **INV-540-126** [Abduction and explanatory comparison] Hypotheses are distinguished from observations.
- **INV-540-127** [Abduction and explanatory comparison] Each hypothesis has explicit explanatory targets.
- **INV-540-128** [Abduction and explanatory comparison] Each hypothesis has supporting evidence references.
- **INV-540-129** [Abduction and explanatory comparison] Each hypothesis has disconfirming evidence references.
- **INV-540-130** [Abduction and explanatory comparison] Alternative explanations are not hidden by a single winner.
- **INV-540-131** [Abduction and explanatory comparison] Explanatory coverage is assessed.
- **INV-540-132** [Abduction and explanatory comparison] Internal consistency is assessed.
- **INV-540-133** [Abduction and explanatory comparison] Mechanism assumptions are stated.
- **INV-540-134** [Abduction and explanatory comparison] Auxiliary assumptions are stated.
- **INV-540-135** [Abduction and explanatory comparison] Simplicity is evaluated under declared constraints.
- **INV-540-136** [Abduction and explanatory comparison] Novelty is not treated as evidence strength.
- **INV-540-137** [Abduction and explanatory comparison] Familiarity is not treated as truth.
- **INV-540-138** [Abduction and explanatory comparison] A plausible story is not accepted without evidence.
- **INV-540-139** [Abduction and explanatory comparison] Hypotheses generate discriminating predictions where possible.
- **INV-540-140** [Abduction and explanatory comparison] Predictions are distinguished from observed outcomes.
- **INV-540-141** [Abduction and explanatory comparison] Failure to find a rival is not proof of a preferred hypothesis.
- **INV-540-142** [Abduction and explanatory comparison] Background knowledge versions are recorded.
- **INV-540-143** [Abduction and explanatory comparison] Explanatory criteria are disclosed.
- **INV-540-144** [Abduction and explanatory comparison] Unresolved alternatives remain visible.
- **INV-540-145** [Abduction and explanatory comparison] Hypothesis ranking is not a truth registry.
- **INV-540-146** [Abduction and explanatory comparison] Abductive confidence semantics are stated.
- **INV-540-147** [Abduction and explanatory comparison] Explanatory fit is not confused with causal identification.
- **INV-540-148** [Abduction and explanatory comparison] A hypothesis can be useful for exploration while weakly supported.
- **INV-540-149** [Abduction and explanatory comparison] Hypothesis promotion requires separate evidence governance.
- **INV-540-150** [Causal and counterfactual validity] Association is not automatically causal.
- **INV-540-151** [Causal and counterfactual validity] Temporal precedence is necessary but not sufficient for causation.
- **INV-540-152** [Causal and counterfactual validity] Confounders are considered.
- **INV-540-153** [Causal and counterfactual validity] Selection effects are considered.
- **INV-540-154** [Causal and counterfactual validity] Collider bias is considered where relevant.
- **INV-540-155** [Causal and counterfactual validity] Measurement error in causal variables is considered.
- **INV-540-156** [Causal and counterfactual validity] Causal graph assumptions are explicit.
- **INV-540-157** [Causal and counterfactual validity] Intervention assumptions are explicit.
- **INV-540-158** [Causal and counterfactual validity] Identifiability is evaluated for the target estimand.
- **INV-540-159** [Causal and counterfactual validity] Unidentifiable effects are not reported as identified.
- **INV-540-160** [Causal and counterfactual validity] Counterfactual baseline is defined.
- **INV-540-161** [Causal and counterfactual validity] Counterfactual model assumptions are explicit.
- **INV-540-162** [Causal and counterfactual validity] Potential outcomes are not treated as observed outcomes.
- **INV-540-163** [Causal and counterfactual validity] Mechanism claims require mechanism evidence or qualification.
- **INV-540-164** [Causal and counterfactual validity] Reverse causation is considered where plausible.
- **INV-540-165** [Causal and counterfactual validity] Common-cause alternatives are considered.
- **INV-540-166** [Causal and counterfactual validity] Mediation claims require additional assumptions.
- **INV-540-167** [Causal and counterfactual validity] Transportability across domains is not assumed.
- **INV-540-168** [Causal and counterfactual validity] Causal effect scope is explicit.
- **INV-540-169** [Causal and counterfactual validity] Temporal drift in causal mechanism is considered.
- **INV-540-170** [Causal and counterfactual validity] Causal discovery output is hypothesis unless validated.
- **INV-540-171** [Causal and counterfactual validity] Simulation of causal model is not empirical confirmation.
- **INV-540-172** [Causal and counterfactual validity] Causal uncertainty is reported separately.
- **INV-540-173** [Causal and counterfactual validity] Conflicting causal structures remain available for review.
- **INV-540-174** [Causal and counterfactual validity] Causal language is calibrated to evidence strength.
- **INV-540-175** [Uncertainty, conflict and robustness] Uncertainty sources are represented separately.
- **INV-540-176** [Uncertainty, conflict and robustness] Data incompleteness is not conflated with measurement noise.
- **INV-540-177** [Uncertainty, conflict and robustness] Model uncertainty is not conflated with sampling variability.
- **INV-540-178** [Uncertainty, conflict and robustness] Ambiguity is not converted into numeric probability without model.
- **INV-540-179** [Uncertainty, conflict and robustness] Confidence score semantics are documented.
- **INV-540-180** [Uncertainty, conflict and robustness] Uncertainty propagates through dependent claims.
- **INV-540-181** [Uncertainty, conflict and robustness] Unsupported independence assumptions are prohibited.
- **INV-540-182** [Uncertainty, conflict and robustness] Correlated evidence is not double-counted.
- **INV-540-183** [Uncertainty, conflict and robustness] Source conflict is retained.
- **INV-540-184** [Uncertainty, conflict and robustness] Temporal disagreement is analyzed before merging.
- **INV-540-185** [Uncertainty, conflict and robustness] Definition disagreement is analyzed before merging.
- **INV-540-186** [Uncertainty, conflict and robustness] Method disagreement is analyzed before merging.
- **INV-540-187** [Uncertainty, conflict and robustness] Conflicting values are not averaged without justification.
- **INV-540-188** [Uncertainty, conflict and robustness] Counterexamples are searched for material claims.
- **INV-540-189** [Uncertainty, conflict and robustness] Defeaters are linked to affected inference steps.
- **INV-540-190** [Uncertainty, conflict and robustness] Sensitivity to assumptions is assessed where feasible.
- **INV-540-191** [Uncertainty, conflict and robustness] Alternative model comparison is recorded.
- **INV-540-192** [Uncertainty, conflict and robustness] Robustness is not claimed without perturbation checks.
- **INV-540-193** [Uncertainty, conflict and robustness] Uncertainty cannot decrease without a recorded reason.
- **INV-540-194** [Uncertainty, conflict and robustness] Abstention is allowed when evidence is inadequate.
- **INV-540-195** [Uncertainty, conflict and robustness] Escalation is used when required by risk or authority.
- **INV-540-196** [Uncertainty, conflict and robustness] A single aggregate confidence hides no critical dimension.
- **INV-540-197** [Uncertainty, conflict and robustness] Unresolved conflict is visible in final output.
- **INV-540-198** [Uncertainty, conflict and robustness] Unknown remains unknown after synthesis.
- **INV-540-199** [Uncertainty, conflict and robustness] Calibration is evaluated separately from logical validity.
- **INV-540-200** [Revision, testing and governance] New evidence triggers dependency impact analysis.
- **INV-540-201** [Revision, testing and governance] Revised conclusion receives a new version.
- **INV-540-202** [Revision, testing and governance] Superseded conclusion remains historically linked subject to policy.
- **INV-540-203** [Revision, testing and governance] Revocation is routed through AL-538.
- **INV-540-204** [Revision, testing and governance] Reasoning does not consolidate memory automatically.
- **INV-540-205** [Revision, testing and governance] Learning candidates route through AL-528 governance.
- **INV-540-206** [Revision, testing and governance] Test proposal distinguishes planned and executed tests.
- **INV-540-207** [Revision, testing and governance] Simulation result is not represented as real-world observation.
- **INV-540-208** [Revision, testing and governance] External experiment requires authorization.
- **INV-540-209** [Revision, testing and governance] Test acceptance criteria are defined before execution where possible.
- **INV-540-210** [Revision, testing and governance] Test outcome links to method and raw evidence.
- **INV-540-211** [Revision, testing and governance] Negative test outcome is retained.
- **INV-540-212** [Revision, testing and governance] Reproducibility inputs are versioned.
- **INV-540-213** [Revision, testing and governance] Budget limits are recorded.
- **INV-540-214** [Revision, testing and governance] Resource pressure does not silently skip critical safety checks.
- **INV-540-215** [Revision, testing and governance] Access policy applies to evidence and derived artifacts.
- **INV-540-216** [Revision, testing and governance] Sensitive evidence is minimized in explanation outputs.
- **INV-540-217** [Revision, testing and governance] Audit logs follow retention and purpose limitation.
- **INV-540-218** [Revision, testing and governance] Human authority is respected where required.
- **INV-540-219** [Revision, testing and governance] No automatic permanent self-modification is authorized.
- **INV-540-220** [Revision, testing and governance] No unverified completion claim is allowed.
- **INV-540-221** [Revision, testing and governance] No CI workflow is added by this specification.
- **INV-540-222** [Revision, testing and governance] No SQL migration is implied by documentary contracts.
- **INV-540-223** [Revision, testing and governance] Validation scenarios remain NOT_STARTED until executed.
- **INV-540-224** [Revision, testing and governance] No AGI or consciousness claim follows from reasoning specification.

## Read-only views

| View | Назначение и поля |
|---|---|
| reasoning_task_view | task_id, owner, question, goal, scope, constraints |
| evidence_snapshot_view | snapshot_id, canonical_refs, source_versions, capture_time |
| premise_registry_view | premise_id, type, provenance, scope, epistemic_status |
| argument_graph_view | nodes, typed_edges, dependencies, version |
| inference_step_view | step_id, mode, rule_ref, assumptions, defeaters |
| hypothesis_competition_view | alternatives, explanatory_targets, support, attacks |
| causal_identifiability_view | estimand, graph_assumptions, confounders, status |
| uncertainty_decomposition_view | data, measurement, model, sampling, ambiguity, conflict |
| contradiction_and_defeater_view | conflicts, counterexamples, affected_claims, resolution_status |
| robustness_assessment_view | perturbations, sensitivity, alternative_models, outcomes |
| conclusion_contract_view | statement, type, scope, evidence, uncertainty, limitations |
| reasoning_explanation_view | premises, material_steps, rules, alternatives, caveats |
| test_proposal_view | hypotheses, discriminating_outcomes, method, risks, criteria |
| revision_impact_view | prior_version, changed_inputs, dependent_claims, recheck_status |
| reasoning_audit_view | versions, access_decisions, checks, budget, stop_reason |


## Additional governance and execution invariants

- **INV-540-225** [Governance and execution] Reasoning artifact access is checked independently of source evidence access.
- **INV-540-226** [Governance and execution] External evidence is not promoted to canonical knowledge by reasoning.
- **INV-540-227** [Governance and execution] Reasoning output cannot override source-owner correction or revocation.
- **INV-540-228** [Governance and execution] Task-specific assumptions expire with the task unless separately governed.
- **INV-540-229** [Governance and execution] An inference rule has a declared applicability domain.
- **INV-540-230** [Governance and execution] Rule exceptions and known failure modes are recorded.
- **INV-540-231** [Governance and execution] Rule changes create a new reasoning artifact version.
- **INV-540-232** [Governance and execution] Conflicting rule versions are not mixed silently.
- **INV-540-233** [Governance and execution] Model outputs retain model identity and parameter/version metadata.
- **INV-540-234** [Governance and execution] Simulation inputs and boundary conditions are preserved.
- **INV-540-235** [Governance and execution] Simulation nondeterminism and random seeds are recorded where relevant.
- **INV-540-236** [Governance and execution] An unavailable verifier is reported as unavailable, not passed.
- **INV-540-237** [Governance and execution] Human review decisions retain reviewer authority and scope.
- **INV-540-238** [Governance and execution] Review disagreement is preserved rather than collapsed into a vote.
- **INV-540-239** [Governance and execution] Safety-critical conclusions require the applicable domain review.
- **INV-540-240** [Governance and execution] High-impact recommendations disclose residual uncertainty.
- **INV-540-241** [Governance and execution] Recommendation utility is not used as evidence of factual truth.
- **INV-540-242** [Governance and execution] Evidence absence is distinguished from evidence of absence.
- **INV-540-243** [Governance and execution] Source credibility is assessed by provenance and method, not popularity.
- **INV-540-244** [Governance and execution] Independent replication requires independent data or procedure as defined by domain.
- **INV-540-245** [Governance and execution] Data leakage between training and evaluation is considered.
- **INV-540-246** [Governance and execution] Benchmark performance is not treated as proof of general reasoning competence.
- **INV-540-247** [Governance and execution] Adversarial counterexamples are included in evaluation where appropriate.
- **INV-540-248** [Governance and execution] Reasoning artifacts do not contain unrestricted copies of protected source content.
- **INV-540-249** [Governance and execution] Resource budget exhaustion is reflected in coverage and stop reason.
- **INV-540-250** [Governance and execution] Partial reasoning results are marked incomplete and not presented as final.