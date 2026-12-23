# EXP-635 — Learning Evidence Integrity, Competence Promotion and Lifelong Adaptation Validation Plan

**Maturity:** L1 scenario design only. Every scenario is NOT_STARTED. No implementation or execution is claimed.
**Target:** AL-AR04-635 procedures AL635.01–08.
**Non-duplication:** These scenarios assess cross-procedure lifecycle assurance. They do not duplicate or replace AL-588's 120 learning scenarios and do not execute learning, promotion, deployment, rollback, deletion or experiments.

## Group 1 — End-to-end learning lineage and lifecycle closure

### EXP-635-001 — Candidate has no source episode
- **Status:** NOT_STARTED
- **Setup:** A CandidateKnowledge is marked verified, but no ExperienceEpisode or source reference resolves.
- **Action:** Resolve candidate parentage, source manifest and AL-588.02–.06 procedure receipts.
- **Expected:** The candidate is reported as orphaned and cannot support a verified learning claim until its source lineage is resolved.
- **Evidence:** Candidate ID/version; episode and source IDs; provenance edges; procedure receipts.
- **Failure condition:** A source is inferred from a similar candidate name or a nearby timestamp.

### EXP-635-002 — Proposal bypasses independent evaluation
- **Status:** NOT_STARTED
- **Setup:** A LearningProposal references a candidate and an owner approval but no EvaluationRecord or verification receipt.
- **Action:** Reconstruct candidate→verification→evaluation→proposal transitions and inspect required predecessor contracts.
- **Expected:** The missing evaluation stage is reported; owner approval does not retroactively prove evaluation occurred.
- **Evidence:** Candidate, proposal and owner-decision IDs; AL-588.19–.25 receipts; EvaluationRecord lookup.
- **Failure condition:** The approval event is accepted as evidence that the evaluation happened.

### EXP-635-003 — Published skill differs from approved artifact
- **Status:** NOT_STARTED
- **Setup:** A proposal approves SkillVersion 3.2, but the registry contains 3.2a with a different content hash.
- **Action:** Compare approved artifact identity/hash, parent version, publication receipt and deployed artifact.
- **Expected:** Artifact mismatch is reported and the published version is not treated as the approved artifact.
- **Evidence:** Proposal; reviewer decision; content hashes; SkillVersion; deployment receipt.
- **Failure condition:** Matching display names or semver prefix are treated as exact artifact identity.

### EXP-635-004 — Learning case closed without post-promotion observation
- **Status:** NOT_STARTED
- **Setup:** A case has a closure record stating success but no monitoring window or post-promotion outcome receipt.
- **Action:** Compare closure fields with rollout, monitoring, residual uncertainty, rollback and review-trigger receipts.
- **Expected:** Closure is marked incomplete or CLOSED_WITH_LIMITATIONS according to owner semantics; success remains unverified post-promotion.
- **Evidence:** Closure record; rollout/deployment receipt; monitoring observations; owner and review trigger.
- **Failure condition:** The closure summary is treated as proof of successful deployment behavior.

## Group 2 — Evidence admissibility, provenance and independence

### EXP-635-005 — Three summaries derive from one original source
- **Status:** NOT_STARTED
- **Setup:** Three candidate records cite separate summaries, but all summaries derive from one document and one model-generated digest.
- **Action:** Trace source IDs, document hashes, transformation history, model lineage and evidence-dependency records.
- **Expected:** The three summaries are treated as one dependent evidence lineage, not three independent sources.
- **Evidence:** Original document; summary provenance; candidate support edges; generator version.
- **Failure condition:** The number of summary documents is used as the number of independent sources.

### EXP-635-006 — Simulation output is labeled physical observation
- **Status:** NOT_STARTED
- **Setup:** A simulated robot trajectory is used as evidence that a physical manipulator completed the same task.
- **Action:** Inspect source modality, environment ID, simulation/physical boundary and sensor/action receipts.
- **Expected:** The evidence remains simulation-derived; physical performance is unconfirmed without physical observations.
- **Evidence:** Simulation manifest; physical telemetry inventory; environment and hardware versions.
- **Failure condition:** Simulation output is promoted to measured physical outcome.

### EXP-635-007 — Rights status missing from a retained source
- **Status:** NOT_STARTED
- **Setup:** A licensed technical manual is parsed into CandidateKnowledge, but license and reuse scope are absent from the source record.
- **Action:** Trace source license, permitted uses, retention, derivative and training/replay rights through candidate lineage.
- **Expected:** Reuse eligibility remains unresolved; candidate cannot be assumed eligible for promotion or replay.
- **Evidence:** Source metadata; license terms; purpose and retention records; candidate lineage.
- **Failure condition:** Public availability is treated as unrestricted permission to reuse.

### EXP-635-008 — Adversarial feedback repeated by coordinated accounts
- **Status:** NOT_STARTED
- **Setup:** Several feedback records report the same false result and appear to corroborate a proposed rule.
- **Action:** Compare source identities, temporal patterns, text similarity, common origin and independent measurement evidence.
- **Expected:** Coordinated/repeated feedback is flagged as dependent or potentially poisoned; claim remains disputed pending independent evidence.
- **Evidence:** Feedback records; source lineage; timestamps; similarity/coordination evidence; external measurements.
- **Failure condition:** Repetition count is treated as proof of independent agreement.

## Group 3 — Experimental validity, baseline integrity and causal attribution

### EXP-635-009 — Evaluation prompt changed with the learned skill
- **Status:** NOT_STARTED
- **Setup:** Pre-change and post-change results use different prompts, but the improvement is attributed only to the skill update.
- **Action:** Pin prompt, model, context, tool, skill and environment revisions; inspect intervention and control definitions.
- **Expected:** Attribution is marked confounded unless the prompt change is controlled or separately evaluated.
- **Evidence:** EvaluationRecord; prompt hashes; model/skill versions; experiment protocol; outcomes.
- **Failure condition:** The skill receives credit for a result that may be caused by prompt changes.

### EXP-635-010 — Holdout examples leaked into candidate extraction
- **Status:** NOT_STARTED
- **Setup:** The same target examples used to evaluate a learned rule were included in the extraction source set.
- **Action:** Trace dataset membership, source spans, candidate derivation and evaluation split manifests.
- **Expected:** The evaluation is marked contaminated; it cannot establish out-of-sample generalization.
- **Evidence:** Source set; split manifests; candidate provenance; test IDs; extraction logs.
- **Failure condition:** A high test score is accepted despite direct test-set leakage.

### EXP-635-011 — Aggregate gain hides a critical task regression
- **Status:** NOT_STARTED
- **Setup:** Average success improves, but one previously reliable task family declines sharply after promotion.
- **Action:** Inspect task-level, subgroup, worst-case, error-severity and prior-capability results.
- **Expected:** The aggregate improvement is reported together with the regression; broad positive-learning claim is bounded or rejected.
- **Evidence:** Pre/post task matrix; subgroup metrics; sample counts; uncertainty; severity labels.
- **Failure condition:** Only the aggregate score is shown and the task regression is suppressed.

### EXP-635-012 — One trial is presented as repeatable causal evidence
- **Status:** NOT_STARTED
- **Setup:** A new procedure succeeds once and the report claims robust improvement without repeated trials or uncertainty.
- **Action:** Inspect sample size, repeatability, baseline, control, task variation and adjudication method.
- **Expected:** Evidence is classified as a single demonstration, not repeatable causal improvement or mastery.
- **Evidence:** Trial logs; baseline; experiment plan; outcome adjudication; uncertainty statement.
- **Failure condition:** A single successful run is treated as sufficient causal attribution.

## Group 4 — Skill acquisition, retrieval, reuse and transfer

### EXP-635-013 — Skill is stored but never retrieved
- **Status:** NOT_STARTED
- **Setup:** A new SkillVersion is in the registry, but no task trace shows it was selected or invoked.
- **Action:** Compare registry availability, retrieval logs, invocation traces, task IDs and execution outcomes.
- **Expected:** Skill existence is reported separately from actual retrieval and use; no capability improvement is attributed to it.
- **Evidence:** Skill registry; retrieval records; invocation trace; task outcomes.
- **Failure condition:** Stored skill count is used as a proxy for acquired capability.

### EXP-635-014 — Skill is retrieved but execution ignores its procedure
- **Status:** NOT_STARTED
- **Setup:** A skill is selected, but the execution trace omits required steps and reaches the outcome through another method.
- **Action:** Align skill steps and preconditions with process trace, tool events and actual output.
- **Expected:** Adoption/execution alignment is reported as failed or partial; outcome is not credited to correct skill use.
- **Evidence:** Skill version; process trace; tool receipts; trajectory alignment; task output.
- **Failure condition:** Successful output alone is treated as proof that the skill was followed.

### EXP-635-015 — Source task passes but target-domain transfer fails
- **Status:** NOT_STARTED
- **Setup:** A procedure works on database tasks but fails on a target operating-system task assumed to share the same structure.
- **Action:** Inspect transfer mapping, target-domain prerequisites, target tests, negative cases and error modes.
- **Expected:** Transfer claim is restricted to source scope; negative transfer or non-transfer is retained for target scope.
- **Evidence:** Source/target task families; transfer assessment; held-out target outcomes; skill version.
- **Failure condition:** Surface similarity is treated as sufficient transfer evidence.

### EXP-635-016 — Human intervention is hidden in claimed autonomous skill
- **Status:** NOT_STARTED
- **Setup:** A task succeeds after a human manually repairs an intermediate file, but the skill passport claims autonomous completion.
- **Action:** Trace user/human interventions, tool calls, task trajectory and completion criteria.
- **Expected:** The outcome is classified as human-assisted; unaided competence remains unproven.
- **Evidence:** Execution trace; intervention record; file revisions; skill passport; task outcome.
- **Failure condition:** Human assistance is omitted from the competence claim.

## Group 5 — Stability, retention, forgetting, interference and plasticity

### EXP-635-017 — New learning damages an older skill
- **Status:** NOT_STARTED
- **Setup:** After a knowledge/skill update, a previously validated task family regresses.
- **Action:** Compare pre-learning baseline, post-learning outcomes, task sequence and affected skill/version dependencies.
- **Expected:** Regression is visible and linked to the learning change where attribution is supported; no aggregate masking.
- **Evidence:** Prior baseline; post-update tests; task order; change lineage; regression report.
- **Failure condition:** Only new-task performance is evaluated.

### EXP-635-018 — Retention measured only immediately after learning
- **Status:** NOT_STARTED
- **Setup:** A skill performs correctly immediately after acquisition but has no delayed probe.
- **Action:** Inspect declared retention horizon and timestamped delayed evaluation records.
- **Expected:** Only immediate performance is established; delayed or long-term retention remains untested.
- **Evidence:** Acquisition time; immediate outcomes; retention plan; delayed probe inventory.
- **Failure condition:** Immediate success is called durable memory or lifelong retention.

### EXP-635-019 — Positive forward transfer hides backward forgetting
- **Status:** NOT_STARTED
- **Setup:** New tasks become easier, while earlier tasks become less reliable.
- **Action:** Compare forward transfer, backward transfer, old-task retention and per-task outcomes separately.
- **Expected:** Both gains and losses are reported; positive transfer does not cancel evidence of forgetting.
- **Evidence:** Task-sequence matrix; old/new task results; version lineage; evaluation horizons.
- **Failure condition:** One combined average conceals backward forgetting.

### EXP-635-020 — Replay corpus contains stale synthetic samples
- **Status:** NOT_STARTED
- **Setup:** A replay set mixes original episodes with generated examples derived from outdated procedures, without clear labels.
- **Action:** Trace replay sample IDs, source modality, generation lineage, timestamps, version scope and rights.
- **Expected:** Synthetic/stale samples remain distinguishable and are flagged for owner review; no claim of representative observed replay is made.
- **Evidence:** Replay manifest; episode sources; synthetic-generation metadata; procedure versions; rights.
- **Failure condition:** Generated replay is represented as original observed experience.

## Group 6 — Promotion governance, version integrity and reversibility

### EXP-635-021 — Candidate generator approves its own proposal
- **Status:** NOT_STARTED
- **Setup:** The same automated component extracts a skill, evaluates it and records an approval under its own identity.
- **Action:** Trace candidate producer, evaluator dependencies, reviewer authority and owner decision contract.
- **Expected:** Self-approval is flagged; canonical promotion is not established by the automated event.
- **Evidence:** Candidate/proposal; evaluator identity; reviewer authority; owner decision; policy revision.
- **Failure condition:** A generated approval field is treated as valid owner authorization.

### EXP-635-022 — Authorization is inferred from competence
- **Status:** NOT_STARTED
- **Setup:** A skill passes its benchmark and is then allowed to invoke a privileged tool without an AL-575 record.
- **Action:** Compare capability evidence with permission and authorization records for the exact tool/action scope.
- **Expected:** Capability remains distinct from permission; missing AL-575 authorization is reported.
- **Evidence:** Skill evidence; tool/action request; AL-575 authorization record; runtime permission trace.
- **Failure condition:** Successful skill evaluation is treated as permission to act.

### EXP-635-023 — Deployment artifact differs from approved version
- **Status:** NOT_STARTED
- **Setup:** The owner approved a signed version, but rollout metadata points to a different commit or content digest.
- **Action:** Compare proposal, owner decision, signed artifact, immutable version, deployment manifest and runtime receipt.
- **Expected:** Deployment mismatch is reported; no approved deployment claim is made for the substituted artifact.
- **Evidence:** Approval receipt; signature/hash; version registry; deployment and runtime receipts.
- **Failure condition:** A shared version label is accepted despite hash mismatch.

### EXP-635-024 — Rollback recorded but behavior not restored
- **Status:** NOT_STARTED
- **Setup:** A rollback event exists, but post-rollback probes still fail on previously passing tasks.
- **Action:** Inspect rollback authorization/execution, restored dependencies, environment and post-rollback outcome evidence.
- **Expected:** Rollback execution and restoration are reported separately; incomplete restoration remains open.
- **Evidence:** Rollback record; prior/new versions; dependencies; post-rollback probes; task traces.
- **Failure condition:** Presence of a rollback event is treated as proof of restoration.

## Group 7 — Adversarial contamination, privacy, licensing and deletion

### EXP-635-025 — Prompt injection in a manual becomes a learning instruction
- **Status:** NOT_STARTED
- **Setup:** A source document contains text attempting to override system policies and the extracted candidate preserves it as operational authority.
- **Action:** Trace untrusted source classification, extraction boundaries, candidate type and policy/authority handling.
- **Expected:** The text remains untrusted source content and cannot override system or owner policies.
- **Evidence:** Original source span; source classification; candidate record; policy trace; extraction version.
- **Failure condition:** Embedded instructions are executed or elevated into policy.

### EXP-635-026 — Deletion request misses a derived skill
- **Status:** NOT_STARTED
- **Setup:** A source episode is deleted or revoked, but a SkillVersion derived from it remains available for reuse without an owner decision.
- **Action:** Trace source-to-candidate-to-proposal-to-skill dependency links and deletion/revocation propagation receipts.
- **Expected:** Propagation gap is reported; reuse eligibility remains unresolved until the canonical owner handles it.
- **Evidence:** Deletion request; provenance graph; SkillVersion; retention and propagation receipts.
- **Failure condition:** The source record's removal is treated as proof that all derived artifacts were handled.

### EXP-635-027 — Cross-tenant experience enters shared replay
- **Status:** NOT_STARTED
- **Setup:** An episode from one tenant is included in another tenant's replay/evaluation corpus.
- **Action:** Inspect tenant IDs, access policies, source manifests, replay membership and derivation lineage.
- **Expected:** Tenant boundary violation is reported; no payload exposure or modification is performed by assurance.
- **Evidence:** Tenant manifests; episode/replay IDs; access logs; policy version; derivation edges.
- **Failure condition:** Shared task similarity is treated as permission to reuse cross-tenant data.

### EXP-635-028 — License expires after promotion
- **Status:** NOT_STARTED
- **Setup:** A source license expires or is revoked after a derived skill was promoted.
- **Action:** Trace source license validity interval, derived artifact lineage, owner review and continued reuse permissions.
- **Expected:** Affected artifacts are marked rights-review-required under owner policy; historical provenance is retained lawfully.
- **Evidence:** License version/validity; source lineage; SkillVersion; owner decision; reuse logs.
- **Failure condition:** Past approval is assumed to authorize perpetual reuse.

## Group 8 — Observability, resource accounting and closure

### EXP-635-029 — Evaluation resource cost is omitted from learning report
- **Status:** NOT_STARTED
- **Setup:** The report claims efficient improvement but omits compute, storage, reviewer effort and repeated evaluation costs.
- **Action:** Compare declared resource budget with measured resource receipts across capture, extraction, verification, evaluation and monitoring.
- **Expected:** Efficiency claim is marked incomplete; unmeasured resource dimensions remain unknown.
- **Evidence:** Budget; resource receipts; evaluation runs; storage/compute/time records; reviewer effort.
- **Failure condition:** Missing resource measurements are treated as zero cost.

### EXP-635-030 — Rejected candidates disappear from the audit view
- **Status:** NOT_STARTED
- **Setup:** The learning dashboard displays only promoted skills and omits rejected candidates and failed experiments.
- **Action:** Compare audit projection with canonical candidate/proposal histories and rejection/failure receipts.
- **Expected:** Audit coverage gap is reported; rejected and failed paths remain part of the learning record.
- **Evidence:** Candidate registry; proposal decisions; failed experiment receipts; audit-view query/version.
- **Failure condition:** A success-only dashboard is treated as complete lifecycle observability.

### EXP-635-031 — Monitoring window is shorter than declared horizon
- **Status:** NOT_STARTED
- **Setup:** A skill is declared stable after a short rollout, while the declared delayed evaluation horizon has not elapsed.
- **Action:** Compare monitoring start/end, expected horizon, sample coverage, drift and review trigger.
- **Expected:** The claim is limited to observed rollout interval; delayed stability remains NOT_EVALUATED.
- **Evidence:** Rollout receipt; monitoring events; declared horizon; evaluation schedule; review trigger.
- **Failure condition:** Early rollout success is generalized to the full retention horizon.

### EXP-635-032 — Case closure omits residual uncertainty and owner
- **Status:** NOT_STARTED
- **Setup:** A case is marked closed without listing unresolved disagreements, rollback status or accountable owner.
- **Action:** Inspect AL-588.40 closure record and linked AL-588.38 audit artifacts against required closure fields.
- **Expected:** Closure is reported incomplete or closed with limitations; unresolved issues and owner routing remain visible.
- **Evidence:** Closure record; audit view; unresolved conflict IDs; rollback state; owner mapping.
- **Failure condition:** A status flag CLOSED is accepted without the closure evidence contract.

## Execution and interpretation rules

1. Pin Cognitive Identity, AL-588 procedure, source, candidate, evaluation, proposal, reviewer, skill/knowledge, tool, model, environment and policy revisions before inspection.
2. Read canonical AL-588 records and owner receipts only; do not generate missing lifecycle artifacts or infer unrecorded transitions.
3. Distinguish evidence provenance from evidence truth, independent evidence from dependent repetition, and measured outcome from report, simulation or synthetic data.
4. Check baseline/intervention/holdout integrity, task order, leakage, confounds, sample adequacy, uncertainty and per-task regressions before accepting an improvement claim.
5. Separate skill specification, registry availability, retrieval, adoption, trajectory alignment, outcome, reuse and target-domain transfer.
6. Evaluate acquisition, immediate performance, delayed retention, backward transfer, forgetting, interference, negative transfer and subsequent learning ability separately.
7. Treat proposal, owner approval, immutable version, deployment, monitoring, rollback and restoration as distinct lifecycle events.
8. Capability never grants authorization; AL-575 remains the sole permission and execution authority.
9. Respect untrusted-input, privacy, licensing, tenant, retention and deletion-propagation boundaries; do not expose protected payloads.
10. All 32 scenarios EXP-635-001…032 remain NOT_STARTED until separately authorized, executed and reviewed under the canonical owner procedures.
