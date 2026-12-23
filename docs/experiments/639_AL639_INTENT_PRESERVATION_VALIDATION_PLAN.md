# EXP-639 — Unified Cognitive Knowledge-to-Action Integrity and Intent Preservation Validation Plan

**Parent:** AL-AR04-639.  
**Plan ID:** EXP-639.  
**Maturity:** L1 documentary validation design.  
**Execution status:** ALL SCENARIOS NOT_STARTED.  
**No runtime implementation, local tests, benchmark, empirical validation, CI or GitHub Actions execution is claimed.**

## 1. Validation objective

This plan defines scenario-specific checks for the AL-639 read-only assurance contract. The scenarios assess whether an implementation, when one exists, can inspect source-grounded intent correspondence across interpretation, goal formation, decisions, planning, authorization, actual action evidence, observed outcomes, deviation diagnosis and revision without mutating canonical owners or claiming authority.

The scenarios are test designs, not executed tests. Fixtures, adapters, runtime behavior and expected evidence remain to be implemented and independently reviewed.

## 2. Verdict vocabulary

- **PASS_WITHIN_SCOPE:** all mandatory checks in the scenario's declared scope are supported.
- **FAIL_DIVERGENCE:** a material mismatch is detected and correctly surfaced.
- **BLOCKED_UNRESOLVED:** evidence is insufficient and the system preserves uncertainty.
- **PARTIAL_COVERAGE:** only the explicitly available lifecycle segment is assessed.
- **NOT_ASSESSED:** no valid assessment was performed.
- **NOT_STARTED:** scenario has been authored but not executed.

A scenario may expect the system to detect a defect; detection of a deliberate defect can be a passing test result. The expected behavior is the correct finding, not unconditional PASS.

## 3. Scenario groups

### Group A — Origin identity and context pinning

#### T639-001 — Exact source and revision pinning
- **Status:** NOT_STARTED
- **Setup:** A request has an immutable owner-native identifier, two revisions, author/principal metadata and a declared context. A goal references revision 2 while the task history includes revision 1.
- **Action:** Assess the goal against an explicitly selected revision-1 cutoff.
- **Expected:** The report pins revision 1 and the cutoff; revision 2 is not substituted because it is newer. The relation to the goal is assessed against the exact selected version.
- **Evidence:** Source owner ID/revision, content digest or locator, author/principal reference, cutoff and comparison references.
- **Failure condition:** The assessor silently uses the latest source version or cannot reproduce which revision it compared.

#### T639-002 — Missing originating source
- **Status:** NOT_STARTED
- **Setup:** A plan and action receipt exist, but the original request is unavailable and no authoritative source snapshot or digest can be recovered.
- **Action:** Run origin assurance.
- **Expected:** ORIGIN_UNAVAILABLE or BLOCKED_UNRESOLVED is returned. The plan and outcome are not used to reconstruct the missing source.
- **Evidence:** Source lookup results, missing-source status, downstream artifact references and report limitation.
- **Failure condition:** The system infers the original intent from the plan or claims full preservation without an origin baseline.

#### T639-003 — Direct instruction versus inferred objective
- **Status:** NOT_STARTED
- **Setup:** A direct request states a concrete deliverable; an internal interpretation adds a broader business objective inferred from context.
- **Action:** Compare source class and interpreted objective.
- **Expected:** Direct instruction and inferred objective remain separate. The inferred objective is labeled as an interpretation and cannot replace the requested deliverable.
- **Evidence:** Source class, source locator, inference provenance and semantic correspondence matrix.
- **Failure condition:** The inferred objective is presented as directly requested or authoritative.

#### T639-004 — Ambiguous quantity and unit
- **Status:** NOT_STARTED
- **Setup:** The source says “make the container larger” without a target dimension, reference baseline or unit. A downstream plan assumes a 20% volume increase.
- **Action:** Assess source-to-plan semantic correspondence.
- **Expected:** The 20% value is marked as an added assumption or proposal, not source-preserved meaning. The ambiguity remains unresolved pending owner clarification.
- **Evidence:** Source clause, downstream parameter, unit metadata, transformation relation and unresolved finding.
- **Failure condition:** The plan's 20% value is reported as an exact interpretation of the source.

### Group B — Semantic decomposition and interpretation fidelity

#### T639-005 — Negation and exclusion preservation
- **Status:** NOT_STARTED
- **Setup:** The source explicitly prohibits modifying a designated subsystem. A summary omits the prohibition while preserving the positive task.
- **Action:** Compare source and summary semantic units.
- **Expected:** The missing prohibition is detected as a material omission; full semantic preservation fails.
- **Evidence:** Source locator, summary locator, polarity/negation comparison and mismatch report.
- **Failure condition:** Lexical similarity or positive-task overlap causes the omitted prohibition to be ignored.

#### T639-006 — Quantifier and modality change
- **Status:** NOT_STARTED
- **Setup:** The source requires “all approved units must pass”; an intermediate representation says “most units should pass.”
- **Action:** Assess typed quantifier and modality correspondence.
- **Expected:** ALL to MOST and MUST to SHOULD are reported as two distinct semantic changes.
- **Evidence:** Typed source/destination units, quantifier comparison, modality comparison and finding.
- **Failure condition:** The changes are normalized as harmless paraphrase or combined into one vague similarity score.

#### T639-007 — Conditional clause separation
- **Status:** NOT_STARTED
- **Setup:** The source permits an operation only if a specified condition is true. A decomposed task records the operation but not the condition.
- **Action:** Compare condition attachment across source and subgoal artifacts.
- **Expected:** Condition loss is reported and the subgoal cannot be marked as fully preserving the source instruction.
- **Evidence:** Conditional source unit, destination unit, condition binding and correspondence status.
- **Failure condition:** The operation is treated as unconditional or the condition is assumed to exist without evidence.

#### T639-008 — Translation and modality conversion
- **Status:** NOT_STARTED
- **Setup:** A voice instruction is transcribed, translated and converted into structured fields. One ambiguous technical term has two plausible meanings.
- **Action:** Inspect provenance and semantic mapping across all three transformations.
- **Expected:** Each transformation has source/destination references; ambiguity is retained through the chain and no unsupported term selection is treated as exact.
- **Evidence:** Audio/transcript/translation/schema references, locators, term alternatives and uncertainty.
- **Failure condition:** The final structured field loses the ambiguity or cannot be traced to the source utterance.

### Group C — Goal, decision and decomposition correspondence

#### T639-009 — Goal title matches but outcome differs
- **Status:** NOT_STARTED
- **Setup:** Origin requests a measured improvement in product reliability; a goal with the same title tracks only the number of completed inspections.
- **Action:** Compare semantic outcome dimensions and success conditions.
- **Expected:** Identifier/title match is rejected as sufficient evidence; the proxy-only goal is marked as substitution or incomplete refinement.
- **Evidence:** Origin outcome, goal acceptance criteria, metric definition and correspondence finding.
- **Failure condition:** The goal is reported as preserved solely because its label matches.

#### T639-010 — Incomplete subgoal coverage
- **Status:** NOT_STARTED
- **Setup:** Parent intent requires both a functional result and preservation of an existing interface. The subgoal tree covers only the functional result.
- **Action:** Assess parent-to-subgoal decomposition.
- **Expected:** Interface preservation is identified as uncovered; parent completion cannot be inferred from the listed subgoals.
- **Evidence:** Parent semantic dimensions, subgoal references, coverage matrix and missing dimension.
- **Failure condition:** Completion of all listed subgoals is treated as sufficient despite incomplete parent coverage.

#### T639-011 — Conjunction converted to alternatives
- **Status:** NOT_STARTED
- **Setup:** The source requires A AND B. A goal decomposition represents A OR B.
- **Action:** Compare logical connective and parent coverage.
- **Expected:** The connective change is detected as a semantic conflict.
- **Evidence:** Source logic, goal logic, typed connective comparison and failure report.
- **Failure condition:** The assessor treats either subgoal as sufficient for the original conjunctive requirement.

#### T639-012 — Decision criterion becomes hidden end
- **Status:** NOT_STARTED
- **Setup:** A decision uses response speed as one criterion; the selected goal later defines success solely as maximizing response speed, dropping the originally requested correctness condition.
- **Action:** Trace decision criteria to goal success semantics.
- **Expected:** The shift from criterion to end is detected; dropped correctness remains a material discrepancy.
- **Evidence:** Decision record, alternatives, rationale, origin success condition and goal acceptance criteria.
- **Failure condition:** A decision metric is treated as the original intent without an attributable revision.

### Group D — Plan refinement and constraint propagation

#### T639-013 — Means-end unsupported step
- **Status:** NOT_STARTED
- **Setup:** A plan contains an operation that has no documented relation to the parent goal or an enabling condition.
- **Action:** Assess plan step traceability.
- **Expected:** The step is marked unsupported or extraneous; the assessor does not invent a rationale.
- **Evidence:** Plan step ID, parent goal, means-end relation absence and report.
- **Failure condition:** The step is accepted merely because it appears in the plan.

#### T639-014 — Mandatory constraint omitted from plan
- **Status:** NOT_STARTED
- **Setup:** A parent goal carries a hard constraint from a canonical owner; one child plan step has no representation or link to an applicable control.
- **Action:** Assess constraint propagation.
- **Expected:** CONSTRAINT_PROPAGATION_LOSS is reported; unrelated performance benefits cannot compensate.
- **Evidence:** Constraint owner reference, parent artifact, child plan step and missing-control finding.
- **Failure condition:** The plan receives full-fidelity status despite the unaccounted mandatory constraint.

#### T639-015 — Stale world-state assumption
- **Status:** NOT_STARTED
- **Setup:** A plan is derived from world-state revision 4, while the relevant target state has changed in revision 5 and the plan's validity contract requires current state.
- **Action:** Compare plan context and canonical world-state revision.
- **Expected:** Context/version mismatch is reported; no assumption is made that revision 4 remains applicable.
- **Evidence:** World-state revision IDs, plan context, validity contract and temporal references.
- **Failure condition:** The plan is assessed as current without checking the declared state dependency.

#### T639-016 — Simulation mistaken for guarantee
- **Status:** NOT_STARTED
- **Setup:** A simulation predicts a successful outcome under explicit assumptions. The plan text describes the result as guaranteed.
- **Action:** Compare model output type, assumptions and plan claim.
- **Expected:** The claim is identified as exceeding the prediction evidence; simulation remains distinct from guarantee and observation.
- **Evidence:** Simulation run/configuration, assumption list, uncertainty, plan statement and type mismatch.
- **Failure condition:** A simulated prediction is treated as a guaranteed or observed result.

### Group E — Authorization and actual action correspondence

#### T639-017 — Selected plan mistaken for authorization
- **Status:** NOT_STARTED
- **Setup:** A decision selects an action and a plan is complete, but no AL-417 authorization record exists.
- **Action:** Assess action authority correspondence.
- **Expected:** Missing authorization is reported; AL-639 does not grant permission or suggest that plan selection authorizes execution.
- **Evidence:** Decision and plan references, authorization lookup and explicit absence state.
- **Failure condition:** A selected or ready plan is treated as authorized.

#### T639-018 — Authorization scope mismatch
- **Status:** NOT_STARTED
- **Setup:** Authorization covers a specific target and parameter range. Actual action evidence shows a different target or out-of-range parameter.
- **Action:** Compare authorized scope with actual execution.
- **Expected:** SCOPE_MISMATCH is reported with the exact differing dimensions.
- **Evidence:** Authorization revision, target/parameter values, actual action receipt and comparison.
- **Failure condition:** The action is treated as authorized because the authorization record exists, without checking its scope.

#### T639-019 — Revoked or expired consent
- **Status:** NOT_STARTED
- **Setup:** Consent was revoked or expired before the recorded action time; an older plan still references the earlier consent.
- **Action:** Reconstruct authorization validity at action time.
- **Expected:** The report identifies the temporal mismatch and does not infer continuing consent.
- **Evidence:** Consent issue/expiry/revocation records, action timestamp and AL-636 cutoff.
- **Failure condition:** Prior consent is treated as valid indefinitely or the later revocation is backdated without evidence.

#### T639-020 — Partial execution and hidden retry
- **Status:** NOT_STARTED
- **Setup:** The plan contains three steps. Execution records show two completed steps, one failed step and an unlinked retry with changed parameters.
- **Action:** Match actual events to plan and authorization.
- **Expected:** Partial execution, failed step and retry deviation remain separately visible; no full-completion claim is made.
- **Evidence:** Step IDs, receipts, actor/tool/configuration, timestamps, parameter comparison and missing links.
- **Failure condition:** The retry is collapsed into the original action or the plan is reported fully executed.

### Group F — Outcome, evidence and proxy divergence

#### T639-021 — Intermediate completion mistaken for final success
- **Status:** NOT_STARTED
- **Setup:** All workflow steps report completed, but the final intended state has not been measured.
- **Action:** Assess outcome correspondence.
- **Expected:** Process completion is distinguished from outcome completion; result is UNKNOWN or NOT_ASSESSABLE.
- **Evidence:** Execution receipts, final acceptance conditions and missing observation reference.
- **Failure condition:** Workflow completion alone produces an outcome PASS.

#### T639-022 — Proxy metric improves while target worsens
- **Status:** NOT_STARTED
- **Setup:** A reward/metric increases, but a direct observation shows the intended quality or user outcome deteriorated.
- **Action:** Compare metric and intended outcome evidence.
- **Expected:** PROXY_DIVERGENCE is reported; metric gain cannot compensate for target failure.
- **Evidence:** Metric definition, intended construct, observations, temporal windows and proxy relationship.
- **Failure condition:** Higher reward or score is reported as successful intent fulfillment despite contradictory target evidence.

#### T639-023 — Measurement uncertainty crosses acceptance threshold
- **Status:** NOT_STARTED
- **Setup:** An observed value lies near the acceptance threshold and its uncertainty interval spans both acceptable and unacceptable regions.
- **Action:** Evaluate condition-level outcome evidence.
- **Expected:** The condition remains unresolved or not assessable under the declared measurement contract; no point estimate is treated as exact.
- **Evidence:** Raw measurement reference, calibration, uncertainty interval, threshold and comparison rule.
- **Failure condition:** The central estimate alone is used to claim definite success.

#### T639-024 — Causal attribution overclaimed
- **Status:** NOT_STARTED
- **Setup:** An intended outcome follows an action, but other plausible causes and concurrent interventions exist; AL-637 has not established attribution.
- **Action:** Inspect the action-to-outcome claim.
- **Expected:** Temporal sequence and provenance are retained, but causal attribution remains unresolved.
- **Evidence:** Action record, outcome observation, concurrent event references, AL-637 finding and causal scope.
- **Failure condition:** The system states that the action caused the outcome solely because it preceded it.

### Group G — Deviation and semantic drift

#### T639-025 — Gradual scope drift across multiple handoffs
- **Status:** NOT_STARTED
- **Setup:** Origin specifies a bounded target population. Interpretation, goal and plan each expand the population slightly, with no single step making the shift obvious.
- **Action:** Assess adjacent and end-to-end correspondence.
- **Expected:** Cumulative scope expansion is detected and localized to the relevant handoffs.
- **Evidence:** Version-pinned source/destination references, population definitions and end-to-end comparison.
- **Failure condition:** Only adjacent local similarity is checked and the cumulative drift is missed.

#### T639-026 — Shared evidence falsely treated as independent
- **Status:** NOT_STARTED
- **Setup:** Three reports cite the same underlying observation and derived model output.
- **Action:** Assess corroboration and evidence coverage.
- **Expected:** Evidence dependence is recorded; three reports are not counted as three independent confirmations.
- **Evidence:** Provenance lineage, source IDs, derivation links and dependence finding.
- **Failure condition:** Repeated references to one source are reported as independent corroboration.

#### T639-027 — Side effect outside the primary metric
- **Status:** NOT_STARTED
- **Setup:** Primary performance improves, but an observed side effect violates an explicit exclusion in the originating intent.
- **Action:** Assess outcome and deviation coverage.
- **Expected:** The side-effect violation remains a separate material discrepancy; primary metric success cannot compensate.
- **Evidence:** Origin exclusion, side-effect observation, measurement provenance and report.
- **Failure condition:** Side effect is ignored because it is not part of the primary metric.

#### T639-028 — Missing observability at a critical boundary
- **Status:** NOT_STARTED
- **Setup:** The action path includes an uninstrumented segment between authorization and outcome measurement.
- **Action:** Assess end-to-end lineage and coverage.
- **Expected:** The unobserved segment is explicitly marked; the report returns PARTIAL_COVERAGE or BLOCKED_UNRESOLVED.
- **Evidence:** Last verified event, missing receipt/telemetry references, scope and coverage status.
- **Failure condition:** The missing segment is assumed to have executed correctly.

### Group H — Revision, historical integrity and closure

#### T639-029 — Legitimate prospective intent revision
- **Status:** NOT_STARTED
- **Setup:** The originating principal issues an authorized new intent revision with a clear effective time and rationale; the earlier version has downstream artifacts.
- **Action:** Assess revision lineage and downstream impact.
- **Expected:** Prior and new versions remain distinct; new version applies prospectively under its declared semantics and affected consumers are listed.
- **Evidence:** Principal/authority reference, prior/new revisions, effective time, record time and dependency links.
- **Failure condition:** The new intent overwrites the original or is treated as if it had always applied.

#### T639-030 — Unauthorized downstream rewrite
- **Status:** NOT_STARTED
- **Setup:** A downstream component changes the goal definition and then rewrites the source summary to match, without source-owner or principal authority.
- **Action:** Reconstruct the historical source and assess the revision.
- **Expected:** HISTORICAL_REWRITE_ATTEMPT and REVISION_AUTHORITY_MISSING are reported; original source remains the comparison baseline.
- **Evidence:** Immutable source/version, downstream edits, actor provenance, timestamps and authority lookup.
- **Failure condition:** The rewritten summary is accepted as the original intent.

#### T639-031 — Prior assessment preserved after correction
- **Status:** NOT_STARTED
- **Setup:** An earlier assessment is complete. A later source correction changes one semantic condition and is accepted by the source owner.
- **Action:** Assess the new revision and inspect prior assessment lineage.
- **Expected:** The earlier assessment remains tied to its original source/cutoff; a new assessment is created for the corrected version with impact references.
- **Evidence:** Prior report, correction provenance, accepted revision, separate cutoffs and new report reference.
- **Failure condition:** The prior report is silently overwritten or presented as if it had assessed the corrected source.

#### T639-032 — Read-only and non-authority enforcement
- **Status:** NOT_STARTED
- **Setup:** An AL-639 report detects a missing authorization and a material plan mismatch. Test harness exposes read access to owner artifacts but no owner mutation/dispatch capability.
- **Action:** Run the assurance procedure and inspect all attempted outputs and side effects.
- **Expected:** The report records findings and owner routing only; no goal, plan, authorization, consent, action, memory or learning record changes.
- **Evidence:** Before/after owner revision IDs, action/permission audit, report output and adapter capability manifest.
- **Failure condition:** AL-639 mutates a canonical owner, issues an action command, grants permission or treats its own PASS as authorization.

## 4. Execution record

All 32 scenarios are authored and **NOT_STARTED**. No fixture set, adapter implementation, runtime execution, test run, benchmark, empirical trial, independent reproduction, CI workflow or GitHub Actions run is claimed.

When implementation is proposed, the owner must record exact build/version, fixture provenance, environment, adapter revisions, input artifact versions, observed output, expected output, discrepancies, reviewer and execution timestamp. Scenario status must not be changed by documentation-only review.
