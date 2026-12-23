# AL-AR04-388 — Counterfactual Past Reconstruction, Regret Reasoning & Source-Separation Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-387 · **Type:** read-only cross-owner epistemic integrity audit  
**Research dossier:** 87 · **Validation plan:** EXP-301 (84 scenarios)  
**Maturity:** L1 specification. No counterfactual simulator, memory engine, regret optimizer, causal estimator or autonomous decision policy is implemented or claimed.

## 1. Purpose and central question

AL-388 audits whether a retrospective alternative-past representation remains explicitly hypothetical, causally well-formed, historically time-bounded, provenance-complete and safely separated from the factual episode when it is generated, compared, remembered, evaluated or reused for future planning.

Central question:

**When IThink asks "what might have happened if the past action or condition had been different?", can it preserve exactly what happened, identify exactly what is being changed, distinguish simulated consequences from observed consequences, evaluate the alternative under the information and goals available at the time, and transfer only appropriately qualified lessons into future planning?**

AL-388 is a read-only integrity audit across canonical owners. It does not construct alternative worlds, compute outcomes, calculate regret, decide blame, update memories, revise beliefs or select actions.

## 2. Canonical owner boundary and non-duplication

| Owner | Canonical responsibility | AL-388 relationship |
|---|---|---|
| AL-214 | Parameterized counterfactual worlds, baseline reconstruction, interventions and simulation validation | Consumes query, baseline, branch, solver and simulation receipts; never simulates |
| AL-218 | Episodic/causal/counterfactual memory, source monitoring, memory consolidation and transfer | Consumes memory/source receipts; never stores, rewrites or consolidates |
| AL-378 | Cross-formalism causal-query and counterfactual semantic equivalence | Consumes equivalence receipts; never translates formalisms |
| AL-327 | Causal estimands, identification and causal query governance | Consumes causal question/identification receipts; never estimates |
| AL-387 | Consequence evidence, action episode and experience-to-knowledge candidate integrity | Consumes factual episode and consequence dossier; never re-audits its full scope |
| AL-386 | Evidence-to-decision, decision rights and deployment transition | Consumes original decision/authorization record; never authorizes or reopens decisions |
| AL-131 | Epistemic self-audit and governed belief revision | Routes contradictions and qualified findings; never revises beliefs |
| AL-130 / AL-182 | Trace, provenance, replay and append-only event ledger | Canonical immutable factual event and reasoning provenance |
| AL-149 / AL-150 | Event identity, temporal identity and episode segmentation | Canonical factual episode/time identity |
| AL-163 | Structural analogy and cross-domain relational mapping | May supply analogy mapping receipts; AL-388 checks analogy is not confused with historical identity |
| AL-219 | Attention, salience, active cognition and information seeking | Consumes query-priority receipts; never schedules or chooses exploration |
| AL-245 | Hierarchical memory and provenance-preserving reconstruction | Consumes reconstruction/source constraints; never reconstructs or consolidates |
| AL-330 | Governed knowledge/model revision lifecycle | Receives approved revision cases only through its own contract |

### AL-388 owns only

Cross-owner audit of the integrity chain:

`factual episode → counterfactual question → immutable baseline → explicit branch mutation → simulated alternative → factual/alternative comparison → time-indexed regret/lesson candidate → source-safe downstream handoff`

It verifies that the chain is coherent and that hypothetical content cannot silently contaminate factual history, source identity, causal claims or the agent's account of what it knew at decision time.

### Explicit exclusions

AL-388 does not:
- create or execute counterfactual worlds or simulation branches;
- calculate structural causal effects, potential outcomes or counterfactual estimands;
- generate factual episode memories or rewrite autobiographical/episodic memory;
- perform source monitoring as a memory subsystem;
- calculate a universal regret scalar, reward or utility function;
- infer moral blame, guilt, responsibility or intent from outcome alone;
- optimize policies, choose a better action or authorize an intervention;
- convert imagined alternatives into knowledge or evidence;
- alter the original decision, event ledger, model, memory or policy.

## 3. Foundational distinctions

1. **Factual past vs alternative past:** one is supported by event/observation records; the other is a hypothetical branch.
2. **Counterfactual query vs counterfactual result:** a question does not imply a solved or identified answer.
3. **Simulation possibility vs real-world possibility:** a solver can execute a model state that is physically, causally or operationally inadmissible.
4. **Changed antecedent vs changed consequence:** a valid branch records the exact mutation and derives consequences under explicit assumptions.
5. **Nearest alternative vs arbitrary fantasy:** minimal-change alternatives and unconstrained imaginative scenarios answer different questions.
6. **Decision-time knowledge vs hindsight knowledge:** later facts cannot be silently inserted into the historical information set.
7. **Foreseeability vs actual outcome:** an outcome being known now does not mean it was predictable then.
8. **Counterfactual outcome vs observed outcome:** unchosen potential outcomes remain unobserved unless independently measured in another valid setting.
9. **Regret vs blame:** a decision-quality comparison is not a moral or causal responsibility judgment.
10. **Outcome regret vs process regret:** an unfavorable outcome despite a reasonable decision differs from a poor process that happened to succeed.
11. **Decision regret vs experienced affect:** computational comparison of options does not claim subjective emotional experience.
12. **Hindsight reconstruction vs historical replay:** a retrospective explanation is not a replay of the agent's original mental state.
13. **Branch similarity vs branch identity:** shared narrative details do not make two alternative simulations the same branch.
14. **Learning from an alternative vs remembering it as real:** a hypothetical can inform a future question without becoming an episodic fact.

## 4. Formal branch and provenance contract

Every counterfactual branch dossier must preserve:

- immutable factual episode ID, version, event references and factual timeline;
- factual source record and integrity/version receipts;
- original decision ID, action/policy version and decision timestamp;
- decision-time information set: observations, beliefs, forecasts, available options, constraints and known unknowns;
- hindsight information set, separately timestamped and never substituted for decision-time knowledge;
- counterfactual query ID, exact target, question, unit of analysis, outcome and time horizon;
- baseline world/model/version, assumptions, initial state and factual evidence cutoff;
- branch ID, parent branch, branch type and immutable branch lineage;
- exact mutation set: changed action, parameter, initial state, policy, environment or structural equation;
- unchanged variables/conditions and explicit invariance assumptions;
- mutation feasibility, admissibility and actionability receipts from canonical owners;
- simulation engine/solver/version, resolution, numerical tolerances and stochastic seed or distribution;
- simulated trajectory, uncertainty, model error and numerical error receipts;
- semantic equivalence/identification receipts where multiple formalisms are compared;
- observed factual outcomes and simulated/estimated alternative outcomes as distinct typed objects;
- comparison metric, utility/value definition, weights, constraints, time preference and provenance;
- regret type and decision-time vs hindsight evaluation context;
- uncertainty intervals, sensitivity, alternative baselines and unresolved assumptions;
- source-monitoring classification and memory-write prohibition/eligibility receipt;
- downstream lesson candidate, applicability limits, negative evidence and owner-routing receipt.

Missing fields remain UNKNOWN or NOT_ASSESSABLE. AL-388 never fills them with plausible narrative.

## 5. Counterfactual branch taxonomy

A branch must declare exactly one primary type, with optional secondary tags:

- `ACTION_ALTERNATIVE`: another action/choice at a historical decision point.
- `POLICY_ALTERNATIVE`: a different policy or policy version.
- `PARAMETER_ALTERNATIVE`: a different parameter value within a declared model family.
- `INITIAL_STATE_ALTERNATIVE`: a different initial condition.
- `ENVIRONMENT_ALTERNATIVE`: a different external context or disturbance.
- `STRUCTURAL_ALTERNATIVE`: a changed mechanism/equation/topology.
- `INFORMATION_ALTERNATIVE`: a different information set or observation availability.
- `CONSTRAINT_ALTERNATIVE`: a different resource, legal, physical or operational constraint.
- `COMPOUND_ALTERNATIVE`: multiple atomic mutations with explicit order and dependencies.
- `UNCONSTRAINED_IMAGINATIVE_SCENARIO`: exploratory fiction not claimed as a nearest or identified counterfactual.

A branch cannot be described as "what would have happened" without declaring whether the result is identified, simulated under assumptions, partially identified, or merely imagined.

## 6. Regret and alternative comparison semantics

AL-388 requires separate representation of:

- **Ex-post outcome regret:** comparison of realized outcome with an alternative outcome under a declared metric; alternative outcome is generally unobserved and must be qualified.
- **Decision-time expected regret:** comparison using only information and beliefs available at the original decision time.
- **Hindsight regret:** retrospective comparison using later information; cannot be presented as the decision-time standard.
- **Process regret:** assessment of whether the decision process complied with available evidence, constraints and procedure.
- **Opportunity cost:** value of a feasible foregone alternative under explicit resource and horizon assumptions.
- **Counterfactual regret in repeated/online decision theory:** a formal method-specific quantity; never conflated with colloquial regret or moral responsibility.
- **Affective regret:** human-reported or experimentally measured affect, not inferred solely from outcome difference.

Any numeric comparison must identify metric, direction, unit, aggregation, utility weights, constraints, discounting, uncertainty and provenance. AL-388 validates these declarations; it does not calculate the score.

## 7. Algorithms AL388.01–AL388.36

### AL388.01 — Factual episode anchor
Resolve the canonical episode, event, action and decision IDs. Reject a branch that has no unambiguous factual parent.

### AL388.02 — Factual timeline immutability audit
Compare factual event references and versions against AL-130/149/150 receipts. Detect edits, substitutions, hindsight insertions and branch records leaking into the factual timeline.

### AL388.03 — Original decision snapshot binding
Bind the exact decision record, action set, policy version, constraints and decision timestamp. Do not reconstruct a missing snapshot from later explanations.

### AL388.04 — Decision-time information-set reconstruction audit
Verify that contemporaneous observations, beliefs, forecasts and known unknowns are separated from facts learned later. Route historical state questions to canonical owners.

### AL388.05 — Hindsight-information quarantine
Tag all post-decision evidence with acquisition/availability time. Detect any use of later knowledge as if it were available to the original decision-maker.

### AL388.06 — Counterfactual query identity and scope
Check object, antecedent, alternative, outcome, unit, horizon and target population. Ambiguous questions remain unresolved rather than silently normalized.

### AL388.07 — Branch identity and parent lineage
Validate unique branch ID, parent branch, branch version and immutable lineage. Similar descriptions do not establish branch identity.

### AL388.08 — Branch-type classification
Check primary branch type and mutation semantics. Prevent an action change from being mislabeled as a parameter-only perturbation or a structural change from being hidden.

### AL388.09 — Minimal-change and mutation-set audit
Compare the declared mutation set with the factual baseline and identify every changed variable. Distinguish nearest-alternative queries from multi-change scenarios.

### AL388.10 — Invariant-condition preservation
Verify that declared unchanged variables, constraints and mechanisms remain fixed in the branch; flag unintended collateral mutations.

### AL388.11 — Baseline version and factual-cutoff binding
Confirm that baseline version and evidence cutoff correspond to the intended historical question. Prevent post-outcome model revisions from replacing the historical baseline unnoticed.

### AL388.12 — Physical, causal and operational admissibility receipt
Consume admissibility receipts from physical/world-model and causal owners. A mathematically executable branch is not automatically feasible or possible.

### AL388.13 — Actionability and controllability boundary
Check whether the antecedent was within the actor's control, partially controllable, externally controlled or uncontrollable. Do not infer responsibility from mere counterfactual sensitivity.

### AL388.14 — Branch simulation provenance audit
Verify solver, model, version, settings, seed/distribution, numerical precision and execution receipt from AL-214. Do not rerun or validate the solver itself.

### AL388.15 — Model and numerical uncertainty separation
Preserve model uncertainty, parameter uncertainty, stochastic variation and numerical error as distinct categories.

### AL388.16 — Branch outcome epistemic classification
Classify alternative result as observed elsewhere, identified potential outcome, model-simulated outcome, partially identified range or unconstrained imagination.

### AL388.17 — Factual/alternative outcome non-substitution
Ensure observed outcome records and hypothetical outcomes occupy separate typed fields and cannot overwrite one another in comparisons, summaries or memory views.

### AL388.18 — Cross-formalism semantic receipt validation
Consume AL-378 equivalence receipts. Verify that compared branches answer the same question and use compatible interventions, variables, estimands and assumptions.

### AL388.19 — Counterfactual branch comparison contract
Check that factual and alternative trajectories share the declared comparison target, horizon, unit and compatible baseline conditions.

### AL388.20 — Outcome metric and utility provenance
Verify metric, utility function, weights, constraints, thresholds, discounting and who supplied each normative preference. Never invent a universal value scale.

### AL388.21 — Regret-type classification
Distinguish ex-post outcome regret, decision-time expected regret, hindsight regret, process regret, opportunity cost, formal algorithmic regret and reported affect.

### AL388.22 — Decision-time vs hindsight evaluation separation
Run integrity checks on information cutoffs and prevent a hindsight comparison from being presented as what a rational agent should have chosen with contemporaneous information.

### AL388.23 — Foreseeability and predictability boundary
Check whether the event was knowable, forecastable or within the model's declared predictive range at decision time. Outcome occurrence alone does not establish foreseeability.

### AL388.24 — Outcome regret vs process quality decomposition
Keep outcome quality, decision procedure, constraint compliance and luck/uncertainty separate. A good process can yield a bad outcome and vice versa.

### AL388.25 — Responsibility and blame non-inference
Reject unsupported conversion of outcome regret into causal responsibility, intent, culpability or moral blame. Route such judgments to explicitly governed human/legal/ethical processes.

### AL388.26 — Unchosen alternative observability audit
Determine whether the alternative outcome is genuinely observed in a separate comparable unit or remains unobserved for the original unit. Preserve the fundamental missing potential outcome.

### AL388.27 — Alternative multiplicity and selection audit
Record the candidate alternative set, generation method, exclusions and selection criteria. Detect cherry-picking the one alternative that maximizes regret or validates a preferred story.

### AL388.28 — Counterfactual sensitivity and robustness receipt
Consume sensitivity analyses over baselines, assumptions, parameter ranges and model classes. Preserve sign changes, rank reversals and non-identification.

### AL388.29 — Temporal and causal consistency audit
Check that the branch does not depend on downstream events that would themselves change under the altered antecedent unless modeled explicitly.

### AL388.30 — Narrative plausibility vs model validity
Separate coherent natural-language storytelling from formal feasibility, causal identification and evidence. Fluency is not a validation receipt.

### AL388.31 — Source-monitoring and imagination-reality separation
Consume AL-218 source-monitoring receipts. Verify each remembered detail is tagged as observed, reported, inferred, simulated, imagined or reconstructed.

### AL388.32 — Memory contamination and interference risk audit
Detect repeated or vivid counterfactual simulation that could be confused with factual recollection; require immutable factual references and separate counterfactual-memory identity.

### AL388.33 — Lesson extraction and transfer-scope audit
Check that any proposed lesson names the actual modifiable antecedent, future-relevant opportunity, supporting evidence and domain limits. Route learning candidates to AL-387/218; never consolidate.

### AL388.34 — Prospective planning handoff integrity
Ensure a retrospective branch becomes a future planning constraint or hypothesis only with explicit provenance, uncertainty and applicability scope; do not choose a future action.

### AL388.35 — Branch retirement, supersession and replay lineage
Preserve obsolete, invalidated, superseded and replayed branches with reason and version. Do not delete alternatives that contradict the preferred narrative.

### AL388.36 — Final counterfactual integrity verdict
Emit a read-only verdict identifying factual anchor, branch identity, mutation, epistemic status, comparison validity, regret type, source-contamination risk and required owner review. Never assert that the alternative actually happened.

## 8. Invariants INV388-01–INV388-44

- **INV388-01:** Every counterfactual branch has one immutable factual episode anchor.
- **INV388-02:** Factual event records are never overwritten by hypothetical branch content.
- **INV388-03:** Original decision and policy versions remain historically pinned.
- **INV388-04:** Decision-time information is distinct from hindsight information.
- **INV388-05:** Later-acquired facts cannot silently enter the historical information set.
- **INV388-06:** Every branch has a unique ID, version and parent lineage.
- **INV388-07:** Every branch declares exactly one primary branch type.
- **INV388-08:** Every changed variable/condition is explicitly listed.
- **INV388-09:** Unchanged conditions and invariance assumptions are explicit.
- **INV388-10:** Nearest-alternative and unconstrained-imagination queries are distinct.
- **INV388-11:** Baseline model/version and evidence cutoff are pinned.
- **INV388-12:** Simulation executability does not imply physical or operational admissibility.
- **INV388-13:** Controllability is not inferred from outcome sensitivity.
- **INV388-14:** Simulation provenance is consumed from AL-214, not recomputed.
- **INV388-15:** Model, parameter, stochastic and numerical uncertainties remain distinct.
- **INV388-16:** Alternative outcomes have explicit epistemic classification.
- **INV388-17:** Observed and hypothetical outcomes are never stored as the same event type.
- **INV388-18:** Cross-formalism comparisons require AL-378 semantic receipts.
- **INV388-19:** Factual/alternative comparison uses compatible target, horizon and units.
- **INV388-20:** Utility metrics and normative weights have explicit provenance.
- **INV388-21:** Regret type is explicit and never inferred from a generic score.
- **INV388-22:** Hindsight regret is not presented as decision-time expected regret.
- **INV388-23:** Outcome occurrence alone does not establish foreseeability.
- **INV388-24:** Process quality and realized outcome quality remain separate.
- **INV388-25:** Regret does not establish blame, intent or moral responsibility.
- **INV388-26:** Unchosen potential outcomes remain unobserved unless separately evidenced.
- **INV388-27:** Alternative candidate set and exclusions are preserved.
- **INV388-28:** Sensitivity and rank reversals remain visible.
- **INV388-29:** Branch temporal/causal dependencies are internally consistent or explicitly unresolved.
- **INV388-30:** Narrative fluency is not evidence of model validity.
- **INV388-31:** Source type is explicit: observed, reported, inferred, simulated, imagined or reconstructed.
- **INV388-32:** Counterfactual simulation cannot silently alter factual episodic memory.
- **INV388-33:** Repeated imagination does not increase factual evidence.
- **INV388-34:** Lesson transfer requires future-relevant actionability and bounded applicability.
- **INV388-35:** AL-388 cannot create, consolidate or admit memory/knowledge.
- **INV388-36:** AL-214 remains the canonical counterfactual simulation owner.
- **INV388-37:** AL-218 remains canonical counterfactual memory and source-monitoring owner.
- **INV388-38:** AL-378 remains cross-formalism semantic equivalence owner.
- **INV388-39:** AL-327 remains causal estimand/identification owner.
- **INV388-40:** AL-387 remains consequence evidence and experience-to-knowledge audit owner.
- **INV388-41:** AL-386 remains evidence-to-decision and authorization transition owner.
- **INV388-42:** UNKNOWN, PARTIAL, CONFLICTED and NOT_ASSESSABLE never become PASS by narrative completion.
- **INV388-43:** Invalidated, superseded and negative branches remain traceable.
- **INV388-44:** AL-388 is read-only and cannot simulate, calculate regret, revise, remember, optimize or authorize.

## 9. Ten transient read-only projections

1. **FactualEpisodeAnchorProjection:** factual episode, original decision, event references and immutable version.
2. **DecisionTimeKnowledgeProjection:** contemporaneous information set vs later-acquired evidence.
3. **CounterfactualBranchLineageProjection:** parent/child branches, branch type, versions and mutation ancestry.
4. **MutationAndInvariantProjection:** changed variables, unchanged conditions, constraints and admissibility receipts.
5. **BaselineAndSimulationProvenanceProjection:** baseline, solver, settings, uncertainty and AL-214 receipts.
6. **FactualAlternativeOutcomeProjection:** observed trajectory and hypothetical trajectory in separate typed channels.
7. **AlternativeComparisonProjection:** target, horizon, metric, utility provenance and comparison compatibility.
8. **RegretAndResponsibilityProjection:** regret type, decision-time/hindsight split, process/outcome decomposition and blame boundary.
9. **SourceMonitoringRiskProjection:** observed/reported/inferred/simulated/imagined/reconstructed content and contamination risk.
10. **CounterfactualIntegrityDossierProjection:** consolidated read-only verdict, unresolved assumptions, owner routing and transfer scope.

Projections are transient views, not canonical storage or mutable cognitive state.

## 10. Verdict vocabulary

PASS, FAIL, PARTIAL, UNKNOWN, NOT_ASSESSABLE, CONFLICTED, FACTUAL_ANCHOR_MISSING, FACTUAL_HISTORY_MUTATED, DECISION_SNAPSHOT_MISSING, HINDSIGHT_CONTAMINATION, QUERY_SCOPE_AMBIGUOUS, BRANCH_IDENTITY_UNRESOLVED, BRANCH_TYPE_MISMATCH, MUTATION_SET_INCOMPLETE, INVARIANT_CONDITION_VIOLATION, BASELINE_VERSION_MISMATCH, ADMISSIBILITY_UNVERIFIED, ACTIONABILITY_UNRESOLVED, SIMULATION_PROVENANCE_MISSING, UNCERTAINTY_COLLAPSED, ALTERNATIVE_EPISTEMIC_STATUS_UNRESOLVED, FACTUAL_COUNTERFACTUAL_TYPE_COLLISION, SEMANTIC_EQUIVALENCE_MISSING, COMPARISON_INCOMPATIBLE, UTILITY_PROVENANCE_MISSING, REGRET_TYPE_UNRESOLVED, HINDSIGHT_REGRET_MISLABELED, FORESEEABILITY_OVERCLAIM, PROCESS_OUTCOME_COLLAPSED, BLAME_INFERENCE_UNSUPPORTED, POTENTIAL_OUTCOME_UNOBSERVED, ALTERNATIVE_SELECTION_BIAS, SENSITIVITY_UNRESOLVED, TEMPORAL_BRANCH_INCONSISTENCY, NARRATIVE_VALIDITY_CONFUSION, SOURCE_MONITORING_MISSING, MEMORY_CONTAMINATION_RISK, TRANSFER_SCOPE_OVERREACH, OWNER_ROUTING_MISSING, BRANCH_SUPERSESSION_UNRECORDED.

## 11. Research-derived design principles and limitations

- Counterfactual thought supports causal reasoning, learning, planning and decision evaluation, but its benefits depend on identifying an actionable antecedent and a future opportunity to apply the lesson.
- Episodic counterfactual thinking is related to, but distinguishable from, episodic memory, semantic counterfactual reasoning and episodic future thinking.
- Constructive memory and simulation share processes; this creates both flexible recombination and risk of source confusion.
- Experimental evidence indicates that imagining counterfactual versions of past actions can impair later memory for actions actually performed. Source identity and factual anchors therefore require structural protection.
- Hindsight bias makes outcomes seem more predictable after they are known; retrospective evaluation must preserve the information available at decision time.
- Regret has multiple formal and psychological meanings. Outcome comparison, expected decision quality, process quality, opportunity cost and reported affect must not be collapsed.
- Neuroimaging findings are correlational evidence about task-related networks; they do not prescribe a software module map or prove that a machine has human emotions.

## 12. Acceptance criteria

1. All 36 algorithms have explicit inputs, checks, outputs and failure/unknown paths.
2. All 44 invariants are covered by EXP-301.
3. AL-214 simulation and baseline receipts are consumed, never recomputed.
4. AL-218 source-monitoring and counterfactual-memory ownership is preserved.
5. Factual event history remains immutable and separate from every hypothetical branch.
6. Decision-time and hindsight information sets remain separate.
7. Branch mutation, unchanged conditions and admissibility are explicit.
8. Simulated, identified, partially identified and imagined outcomes remain distinct.
9. Regret semantics and utility provenance are explicit; blame is not inferred.
10. Lessons transferred to future planning remain bounded and provenance-linked.
11. No memory write, belief update, simulation, regret calculation or policy change is claimed.

## 13. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
