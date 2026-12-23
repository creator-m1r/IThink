# AL-635 — Learning Evidence Integrity, Competence Promotion and Lifelong Adaptation Invariants and Projections

**Status:** L1 read-only assurance catalogue. These are documentary obligations, not runtime conformance claims.
**Canonical owner:** AL-AR04-588 owns learning objects and lifecycle; AL-635 assesses cross-procedure integrity without duplicating its mechanisms.

## 1. Invariants

### End-to-end learning lineage and lifecycle closure

- **INV-635-001:** Every learning claim resolves to the canonical AL-588 ExperienceEpisode, CandidateKnowledge, LearningProposal, EvaluationRecord and KnowledgeVersion/SkillVersion objects applicable to that claim.
- **INV-635-002:** Each lifecycle transition preserves the exact predecessor and successor object IDs, immutable versions, actor, time, rationale, policy version and evidence receipt.
- **INV-635-003:** Experience capture is not interpreted as candidate extraction, candidate extraction as verification, verification as approval, or approval as successful deployment.
- **INV-635-004:** A promoted artifact must be the same exact artifact/version that the authorized owner approved; name similarity does not establish artifact identity.
- **INV-635-005:** Missing, skipped, duplicated, impossible or orphaned lifecycle transitions remain explicit assurance findings.
- **INV-635-006:** A later lifecycle state does not prove that every required earlier procedure completed successfully.
- **INV-635-007:** Every learning case has a closure assessment that preserves retained and rejected changes, unresolved uncertainty, monitoring status, rollback status and review triggers.
- **INV-635-008:** AL-635 creates no replacement learning object, lifecycle state machine, canonical registry or substitute owner contract.

### Evidence admissibility, provenance and independence

- **INV-635-009:** Every material evidence item resolves to its original source or immutable capture, exact span, version, transformation and reuse scope.
- **INV-635-010:** Observed, measured, reported, simulated, synthetic, inferred and generated evidence remain epistemically distinct.
- **INV-635-011:** Repeated statements, copied documents, shared upstream model outputs and derivative summaries are not counted as independent corroboration.
- **INV-635-012:** Evidence dependence is assessed through source, data, model, method, evaluator and assumption lineage.
- **INV-635-013:** Supporting and opposing evidence, counterexamples, missing outcomes and unresolved disagreements remain visible in the claim record.
- **INV-635-014:** Privacy, licensing, confidentiality, retention and deletion obligations apply to source material and every known derived learning artifact.
- **INV-635-015:** Absence of an objection, missing source or unrecorded check is not positive evidence of validity.
- **INV-635-016:** An assurance report cannot upgrade the epistemic status of evidence or establish domain truth solely by auditing its provenance.

### Experimental validity, baseline integrity and causal attribution

- **INV-635-017:** Every learning-improvement claim identifies task family, performance measure, baseline, retained change, evaluation distribution and time horizon.
- **INV-635-018:** Pre-change and post-change comparisons pin the exact system, model, skill, prompt, memory, tool, environment and dataset versions relevant to the result.
- **INV-635-019:** Baseline, control, intervention, holdout, task order, sample size, metrics and stopping criteria are inspectable for the declared experiment.
- **INV-635-020:** Training, validation, test, feedback and evaluator data are checked for leakage, duplication, contamination and adaptive reuse.
- **INV-635-021:** Outcome differences are not attributed to a retained learning change when material prompts, tools, models, environments or task selection changed without control or analysis.
- **INV-635-022:** Aggregate improvements do not conceal task-level, subgroup, boundary-case or worst-case regressions.
- **INV-635-023:** Uncertainty, variance, missing/censored outcomes, repeated-trial limits and sample adequacy remain part of the assessment.
- **INV-635-024:** A single successful task, self-rating, anecdote or persistent memory entry is insufficient evidence of causal learning or broad mastery.

### Skill acquisition, retrieval, reuse and transfer

- **INV-635-025:** A candidate procedure, generated skill document or stored answer is not treated as an established SkillVersion without the canonical skill contract and evidence.
- **INV-635-026:** Skill specification quality, registry availability, retrieval, adoption, execution trajectory and task outcome are separate observable stages.
- **INV-635-027:** A skill's competence claim is bounded by exact version, task family, prerequisites, contraindications, tools and operating conditions.
- **INV-635-028:** Successful source-domain performance does not establish transfer to a target domain.
- **INV-635-029:** Transfer claims require explicit source-target correspondence, differences, assumptions, target-domain tests and boundary evidence.
- **INV-635-030:** Positive transfer, zero transfer and negative transfer remain distinct measured outcomes.
- **INV-635-031:** External tools, human intervention, elevated permissions and model changes are recorded as dependencies, not silently attributed to native skill competence.
- **INV-635-032:** AL-635 does not change canonical skill passports, competence boundaries, skill maturity or registry status.

### Stability, retention, forgetting, interference and plasticity

- **INV-635-033:** New-skill acquisition and prior-skill retention are measured as separate outcomes.
- **INV-635-034:** Retention claims identify the delay/horizon, task family, retrieval conditions, version and evaluation distribution.
- **INV-635-035:** Task-order sensitivity, retrieval competition, interference, forgetting and negative transfer are not collapsed into a single average.
- **INV-635-036:** Replay evidence preserves source provenance and distinguishes observed data from synthetic or generated samples.
- **INV-635-037:** Strong forward transfer does not imply backward retention or absence of forgetting.
- **INV-635-038:** Preserved performance on old tasks does not by itself prove the ability to learn subsequent tasks or preserve plasticity.
- **INV-635-039:** Stability/plasticity trade-offs and resource costs are reported with task-level and sequence-specific evidence.
- **INV-635-040:** AL-635 does not select replay samples, alter memory, change learning strategy or execute consolidation.

### Promotion governance, version integrity and reversibility

- **INV-635-041:** A LearningProposal remains distinct from an authorized owner decision and from a canonical KnowledgeVersion or SkillVersion.
- **INV-635-042:** The candidate generator, self-evaluator or skill executor cannot self-approve a canonical promotion.
- **INV-635-043:** Reviewer authority is checked against the exact artifact, change class, scope and applicable governance policy.
- **INV-635-044:** The approved artifact identity/hash/version is compared with the artifact actually published or deployed.
- **INV-635-045:** Capability acquisition, skill maturity or confidence never grants permissions, policy-editing rights or action authority.
- **INV-635-046:** AL-575 remains the sole authorization boundary for tool access, external experiments and physical/digital actions.
- **INV-635-047:** Rollback metadata, rollback approval, rollback execution and restoration of prior behavior remain separate facts.
- **INV-635-048:** Rejected, deferred, quarantined, superseded and rolled-back versions retain historical provenance and accountable disposition.

### Adversarial contamination, privacy, licensing and deletion

- **INV-635-049:** Imported documents, feedback, tool outputs, generated examples and user content are treated as untrusted evidence, not policy or authority.
- **INV-635-050:** Prompt injection, source laundering, fabricated citations, coordinated repetition and poisoned replay are assessed across the learning lineage.
- **INV-635-051:** Contamination flags propagate to dependent candidates, evaluations, replay artifacts and skills through canonical provenance.
- **INV-635-052:** Purpose limitation, tenant boundaries, data minimization, confidentiality and licensing are checked before reuse and retention.
- **INV-635-053:** Deletion and revocation requests are traced to known derived candidates, summaries, indexes, replay data, evaluations and skill artifacts.
- **INV-635-054:** Missing dependency edges or deletion receipts prevent a claim of complete propagation.
- **INV-635-055:** Audit retention after source deletion follows the applicable governance rules and does not become an unrestricted copy of deleted content.
- **INV-635-056:** AL-635 reports contamination and governance gaps but does not delete, sanitize, quarantine or republish canonical artifacts.

### Observability, resource accounting and closure

- **INV-635-057:** Learning audit views preserve exact links to source episodes, candidates, evaluations, proposals, decisions, versions and post-promotion outcomes.
- **INV-635-058:** Declared resource budgets are compared with measured storage, compute, latency, review effort and evaluation costs.
- **INV-635-059:** Resource efficiency does not override evidence quality, privacy, safety, authorization or required verification.
- **INV-635-060:** Rejected candidates, failed experiments, unused skills, stale retrieval and regressions remain observable rather than omitted from success summaries.
- **INV-635-061:** Post-promotion claims are bounded by the actual monitoring window and observed deployment population.
- **INV-635-062:** Each closed case records residual uncertainty, unresolved disputes, rollback status, owner and future review triggers.
- **INV-635-063:** Missing measurements, incomplete traces or unobserved deployment windows are reported as coverage gaps, not as zero cost or zero failure.
- **INV-635-064:** An audit projection is read-only and does not mutate canonical records, close cases or trigger re-review.

## 2. Read-only projections

- **PROJ-635-001: Learning lineage and lifecycle closure.** Canonical ExperienceEpisode, CandidateKnowledge, LearningProposal, EvaluationRecord, KnowledgeVersion and SkillVersion IDs/versions; AL-588 procedure receipts; lifecycle transitions; actor/time/rationale; orphan and dangling references; case closure and review triggers.

- **PROJ-635-002: Evidence admissibility, provenance and independence.** Original source and exact span; transformation history; evidence type and epistemic status; support/opposition; dependence paths; source reliability; rights/privacy/retention; contamination and missing evidence.

- **PROJ-635-003: Experimental validity and learning attribution.** Pinned baseline/control/intervention; exact system and dependency versions; dataset splits/holdouts; leakage and contamination checks; task order; sample adequacy; per-task and subgroup outcomes; uncertainty; causal attribution class.

- **PROJ-635-004: Skill acquisition and transfer outcomes.** Skill passport/version; specification quality; registry availability; retrieval/adoption; execution trajectory; task outcome; reuse; source/target mapping; target-domain evidence; negative transfer; tool and human dependencies.

- **PROJ-635-005: Stability, retention and plasticity.** Prior/new task baselines; immediate and delayed probes; task sequences/order; forward/backward transfer; forgetting; interference; retrieval competition; replay provenance; future-task acquisition and resource cost.

- **PROJ-635-006: Promotion governance and reversibility.** Proposal and candidate IDs; reviewer and authority; owner decision; approved artifact hash/version; published/deployed artifact; rollout bounds; monitoring; quarantine/supersession; rollback approval/execution/restoration.

- **PROJ-635-007: Adversarial and data-governance propagation.** Untrusted input lineage; prompt injection/poisoning; source laundering; tenant boundaries; privacy/license/purpose; derived-artifact dependency map; retention/deletion/revocation receipts; unresolved propagation gaps.

- **PROJ-635-008: Learning observability, resources and closure.** Audit trace coverage; declared/measured resource use; failures and rejected candidates; deployment monitoring window; residual uncertainty; closure owner; rollback state; future review triggers.

## 3. Interpretation constraints

1. These projections are temporary assurance views over canonical AL-588 and owner records; they are not new learning objects or persistent registries.
2. A complete provenance chain does not prove truth; a reproducible experiment does not establish universal generalization.
3. A verified candidate is not an approved proposal; an approved proposal is not proof of correct deployment; a deployed skill is not proof of retrieval or competence.
4. Positive transfer, retention, negative transfer, forgetting, interference and future plasticity are distinct outcomes.
5. A rollback plan is not a rollback execution, and rollback execution is not proof that all prior behavior was restored.
6. Capability does not imply permission; AL-575 remains the independent authorization owner.
7. A no-deviation result is limited to the exact objects, versions, sources, task sequences, evidence and time horizon inspected.
8. AL-635 is read-only: it cannot learn, consolidate, approve, promote, deploy, quarantine, rollback, delete, execute experiments or change canonical owner records.
