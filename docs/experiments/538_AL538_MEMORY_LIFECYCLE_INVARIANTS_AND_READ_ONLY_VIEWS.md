# AL-AR04-538 — Memory Lifecycle Invariants and Read-only Views

**Статус:** L1 normative design contract; invariants are proposed and not runtime-enforced.

## Invariants

- **INV-538-001** [Ownership and single-memory invariants] AL-538 is a lifecycle governance capability, not a second memory store.
- **INV-538-002** [Ownership and single-memory invariants] Canonical records remain owned by existing subsystems.
- **INV-538-003** [Ownership and single-memory invariants] The World Model remains uniquely owned by AL-113.
- **INV-538-004** [Ownership and single-memory invariants] Entity identity remains owned by AL-055.
- **INV-538-005** [Ownership and single-memory invariants] Learning consolidation remains coordinated with AL-528.
- **INV-538-006** [Ownership and single-memory invariants] Skill knowledge remains owned by AL-529.
- **INV-538-007** [Ownership and single-memory invariants] Evidence authority remains with AL-512/513 and related owners.
- **INV-538-008** [Ownership and single-memory invariants] Working representations remain temporary AL-537 projections.
- **INV-538-009** [Ownership and single-memory invariants] Attention priority remains coordinated by AL-536.
- **INV-538-010** [Ownership and single-memory invariants] Metacognitive uncertainty remains coordinated by AL-535.
- **INV-538-011** [Ownership and single-memory invariants] Goals and plans remain owned by AL-534.
- **INV-538-012** [Ownership and single-memory invariants] Lifecycle metadata does not silently replace canonical content.
- **INV-538-013** [Ownership and single-memory invariants] A lifecycle event does not create a new cognitive identity.
- **INV-538-014** [Ownership and single-memory invariants] Read-only lifecycle views cannot mutate records.
- **INV-538-015** [Ownership and single-memory invariants] A candidate is not automatically a fact.
- **INV-538-016** [Ownership and single-memory invariants] Accepted status does not imply universal scope.
- **INV-538-017** [Ownership and single-memory invariants] Archive does not create a parallel authoritative source.
- **INV-538-018** [Ownership and single-memory invariants] Deletion is executed by the canonical data owner.
- **INV-538-019** [Ownership and single-memory invariants] AL-538 cannot independently grant deletion authority.
- **INV-538-020** [Ownership and single-memory invariants] All transitions preserve canonical ownership references.
- **INV-538-021** [Ownership and single-memory invariants] Cross-owner updates require owner-specific contracts.
- **INV-538-022** [Ownership and single-memory invariants] No duplicate ontology is introduced by lifecycle governance.
- **INV-538-023** [Ownership and single-memory invariants] No autonomous permanent rewrite is permitted.
- **INV-538-024** [Ownership and single-memory invariants] Documentary contracts are not runtime claims.
- **INV-538-025** [Ownership and single-memory invariants] ITHINK_NO_SIMPLIFICATION remains TRUE.
- **INV-538-026** [Candidate intake and evidence] Every candidate has a unique candidate identifier.
- **INV-538-027** [Candidate intake and evidence] Every candidate identifies its source or explicitly states source unknown.
- **INV-538-028** [Candidate intake and evidence] Candidate type is explicit.
- **INV-538-029** [Candidate intake and evidence] Entity binding is explicit or unresolved.
- **INV-538-030** [Candidate intake and evidence] Context binding is explicit or unresolved.
- **INV-538-031** [Candidate intake and evidence] Temporal scope is explicit or unknown.
- **INV-538-032** [Candidate intake and evidence] Epistemic status is explicit.
- **INV-538-033** [Candidate intake and evidence] Evidence references are retained.
- **INV-538-034** [Candidate intake and evidence] Supporting and disconfirming evidence are separately represented.
- **INV-538-035** [Candidate intake and evidence] Source dependence is assessed.
- **INV-538-036** [Candidate intake and evidence] Repeated copies of one source do not count as independent evidence.
- **INV-538-037** [Candidate intake and evidence] Synthetic paraphrases do not create independent corroboration.
- **INV-538-038** [Candidate intake and evidence] Citation chains are traced to common primary sources when possible.
- **INV-538-039** [Candidate intake and evidence] Source reliability is domain-sensitive.
- **INV-538-040** [Candidate intake and evidence] Source date and version are retained when available.
- **INV-538-041** [Candidate intake and evidence] Access rights are checked before intake.
- **INV-538-042** [Candidate intake and evidence] Duplicate detection does not merge distinct events.
- **INV-538-043** [Candidate intake and evidence] Near-duplicate status remains a hypothesis until resolved.
- **INV-538-044** [Candidate intake and evidence] Candidate acceptance has a policy basis.
- **INV-538-045** [Candidate intake and evidence] Review status is distinct from epistemic truth.
- **INV-538-046** [Candidate intake and evidence] Missing evidence is not fabricated.
- **INV-538-047** [Candidate intake and evidence] Unknown provenance remains unknown.
- **INV-538-048** [Candidate intake and evidence] Alternative explanations are retained.
- **INV-538-049** [Candidate intake and evidence] Conflicts are not silently averaged.
- **INV-538-050** [Candidate intake and evidence] Candidate rejection retains permissible audit rationale.
- **INV-538-051** [Consolidation and generalization] Consolidation preserves links to source episodes.
- **INV-538-052** [Consolidation and generalization] A single episode does not automatically establish a universal rule.
- **INV-538-053** [Consolidation and generalization] Generalizations declare their scope.
- **INV-538-054** [Consolidation and generalization] Generalizations declare operating conditions.
- **INV-538-055** [Consolidation and generalization] Generalizations declare temporal validity.
- **INV-538-056** [Consolidation and generalization] Generalizations retain supporting episodes.
- **INV-538-057** [Consolidation and generalization] Generalizations retain counterexamples.
- **INV-538-058** [Consolidation and generalization] Generalizations retain disconfirming evidence.
- **INV-538-059** [Consolidation and generalization] Alternative explanations remain accessible.
- **INV-538-060** [Consolidation and generalization] Correlation is not automatically causal.
- **INV-538-061** [Consolidation and generalization] Simulation is not real-world observation.
- **INV-538-062** [Consolidation and generalization] A procedure is distinct from a descriptive claim.
- **INV-538-063** [Consolidation and generalization] A model is distinct from its evidence base.
- **INV-538-064** [Consolidation and generalization] Confidence is not inferred from repetition count alone.
- **INV-538-065** [Consolidation and generalization] Evidence independence is assessed.
- **INV-538-066** [Consolidation and generalization] Consolidation requires the relevant owner policy.
- **INV-538-067** [Consolidation and generalization] Consolidation is versioned.
- **INV-538-068** [Consolidation and generalization] Intermediate inferences remain traceable.
- **INV-538-069** [Consolidation and generalization] Abstraction does not rewrite source episodes.
- **INV-538-070** [Consolidation and generalization] Exceptions are not discarded for concise summaries.
- **INV-538-071** [Consolidation and generalization] Generalization transfer requires domain validation.
- **INV-538-072** [Consolidation and generalization] Out-of-scope use is detected or flagged.
- **INV-538-073** [Consolidation and generalization] A candidate generated by the system cannot self-validate.
- **INV-538-074** [Consolidation and generalization] A derived summary is not the canonical source.
- **INV-538-075** [Consolidation and generalization] Consolidation outcome is auditable.
- **INV-538-076** [Revision, freshness and conflict] Revalidation can be triggered by time or events.
- **INV-538-077** [Revision, freshness and conflict] Volatile domains use stricter freshness policies than stable domains.
- **INV-538-078** [Revision, freshness and conflict] Validity intervals are preserved.
- **INV-538-079** [Revision, freshness and conflict] Source revocation triggers impact analysis.
- **INV-538-080** [Revision, freshness and conflict] New contradictory evidence triggers review.
- **INV-538-081** [Revision, freshness and conflict] Schema change triggers compatibility review.
- **INV-538-082** [Revision, freshness and conflict] Domain drift triggers scope reassessment.
- **INV-538-083** [Revision, freshness and conflict] Transfer to a new domain requires validation.
- **INV-538-084** [Revision, freshness and conflict] Supersession records the replaced version.
- **INV-538-085** [Revision, freshness and conflict] Supersession scope is explicit.
- **INV-538-086** [Revision, freshness and conflict] Old versions remain historically addressable when permitted.
- **INV-538-087** [Revision, freshness and conflict] Correction does not erase the previous version.
- **INV-538-088** [Revision, freshness and conflict] Revocation is distinct from physical deletion.
- **INV-538-089** [Revision, freshness and conflict] Unresolved conflicts remain unresolved in the record.
- **INV-538-090** [Revision, freshness and conflict] Latest timestamp alone does not determine truth.
- **INV-538-091** [Revision, freshness and conflict] Failed predictions can trigger revalidation.
- **INV-538-092** [Revision, freshness and conflict] Critical incidents can trigger review.
- **INV-538-093** [Revision, freshness and conflict] Changed equipment/software versions can invalidate applicability.
- **INV-538-094** [Revision, freshness and conflict] Regulatory updates can trigger revalidation.
- **INV-538-095** [Revision, freshness and conflict] Entity-binding errors trigger downstream review.
- **INV-538-096** [Revision, freshness and conflict] Context-binding errors trigger downstream review.
- **INV-538-097** [Revision, freshness and conflict] Temporal-binding errors trigger downstream review.
- **INV-538-098** [Revision, freshness and conflict] Model update is distinct from evidence update.
- **INV-538-099** [Revision, freshness and conflict] Interpretation update is distinct from source update.
- **INV-538-100** [Revision, freshness and conflict] Revision has reason, evidence and reviewer/authority references.
- **INV-538-101** [Forgetting, access and archive] De-prioritization does not delete data.
- **INV-538-102** [Forgetting, access and archive] Working-set eviction does not delete canonical memory.
- **INV-538-103** [Forgetting, access and archive] Reduced retrieval priority does not imply falsehood.
- **INV-538-104** [Forgetting, access and archive] Needs-revalidation does not imply falsehood.
- **INV-538-105** [Forgetting, access and archive] Archive does not imply deletion.
- **INV-538-106** [Forgetting, access and archive] Access restriction does not change epistemic status.
- **INV-538-107** [Forgetting, access and archive] Revocation prohibits specified uses according to scope.
- **INV-538-108** [Forgetting, access and archive] Archived data retains permitted provenance and integrity.
- **INV-538-109** [Forgetting, access and archive] Archive retrieval is auditable.
- **INV-538-110** [Forgetting, access and archive] Critical knowledge is not deleted solely due to low access frequency.
- **INV-538-111** [Forgetting, access and archive] Retention balances utility, privacy, cost and obligations.
- **INV-538-112** [Forgetting, access and archive] Retention period has a policy basis.
- **INV-538-113** [Forgetting, access and archive] Retention owner is explicit.
- **INV-538-114** [Forgetting, access and archive] Retention purpose is explicit.
- **INV-538-115** [Forgetting, access and archive] Expiry does not bypass legal hold.
- **INV-538-116** [Forgetting, access and archive] Backups have a defined lifecycle.
- **INV-538-117** [Forgetting, access and archive] Derived copies are included in retention analysis.
- **INV-538-118** [Forgetting, access and archive] Caches and indexes are considered in lifecycle propagation.
- **INV-538-119** [Forgetting, access and archive] Restricted data remains access-controlled in archive.
- **INV-538-120** [Forgetting, access and archive] Restoration from archive rechecks freshness.
- **INV-538-121** [Forgetting, access and archive] Reactivation does not silently restore validity.
- **INV-538-122** [Forgetting, access and archive] A memory may be historically valid but currently inapplicable.
- **INV-538-123** [Forgetting, access and archive] Forgetting operations are typed and distinguishable.
- **INV-538-124** [Forgetting, access and archive] No hidden purge is represented as de-prioritization.
- **INV-538-125** [Forgetting, access and archive] Lifecycle state and truth state remain separate.
- **INV-538-126** [Deletion, authority and legal hold] Deletion requires explicit authority.
- **INV-538-127** [Deletion, authority and legal hold] Deletion scope is identified before execution.
- **INV-538-128** [Deletion, authority and legal hold] Requester identity/authority is verified by the owning policy.
- **INV-538-129** [Deletion, authority and legal hold] Legal hold is checked before deletion.
- **INV-538-130** [Deletion, authority and legal hold] Regulatory retention is checked before deletion.
- **INV-538-131** [Deletion, authority and legal hold] Contractual retention is checked before deletion.
- **INV-538-132** [Deletion, authority and legal hold] Deletion-pending is not deleted.
- **INV-538-133** [Deletion, authority and legal hold] Deletion completion is not claimed before owner confirmation.
- **INV-538-134** [Deletion, authority and legal hold] Derived representations are included in impact analysis.
- **INV-538-135** [Deletion, authority and legal hold] Replicas are included in impact analysis.
- **INV-538-136** [Deletion, authority and legal hold] Backups follow documented expiry or erasure policy.
- **INV-538-137** [Deletion, authority and legal hold] Cryptographic erasure is not claimed without key lifecycle evidence.
- **INV-538-138** [Deletion, authority and legal hold] Tombstones do not retain prohibited deleted content.
- **INV-538-139** [Deletion, authority and legal hold] Audit evidence is minimized and policy-compliant.
- **INV-538-140** [Deletion, authority and legal hold] A legal hold blocks conflicting deletion.
- **INV-538-141** [Deletion, authority and legal hold] A blocked request is transparently reported as blocked.
- **INV-538-142** [Deletion, authority and legal hold] Partial deletion is reported as partial.
- **INV-538-143** [Deletion, authority and legal hold] Deletion propagation has verification evidence.
- **INV-538-144** [Deletion, authority and legal hold] Unauthorized deletion target is rejected.
- **INV-538-145** [Deletion, authority and legal hold] Deletion is idempotent or duplicate requests are safely reconciled.
- **INV-538-146** [Deletion, authority and legal hold] Irreversible operations require explicit review.
- **INV-538-147** [Deletion, authority and legal hold] A deletion request does not authorize unrelated cleanup.
- **INV-538-148** [Deletion, authority and legal hold] Owner boundaries are respected across subsystems.
- **INV-538-149** [Deletion, authority and legal hold] No external action is implied by a proposed plan.
- **INV-538-150** [Deletion, authority and legal hold] Deletion outcome is auditable without retaining forbidden content.
- **INV-538-151** [Lineage, dependency and contamination] Every lifecycle transition has a unique event id.
- **INV-538-152** [Lineage, dependency and contamination] Every transition references the previous state.
- **INV-538-153** [Lineage, dependency and contamination] Every transition references the new state.
- **INV-538-154** [Lineage, dependency and contamination] Every transition has a reason.
- **INV-538-155** [Lineage, dependency and contamination] Every transition records time.
- **INV-538-156** [Lineage, dependency and contamination] Every transition identifies actor or system initiator.
- **INV-538-157** [Lineage, dependency and contamination] Every privileged transition identifies authority.
- **INV-538-158** [Lineage, dependency and contamination] Every transition records policy version.
- **INV-538-159** [Lineage, dependency and contamination] Every transition preserves canonical reference.
- **INV-538-160** [Lineage, dependency and contamination] Every derived claim identifies input claims.
- **INV-538-161** [Lineage, dependency and contamination] Every consolidation has a dependency lineage.
- **INV-538-162** [Lineage, dependency and contamination] Every revision has a version lineage.
- **INV-538-163** [Lineage, dependency and contamination] Every supersession points to successor where known.
- **INV-538-164** [Lineage, dependency and contamination] Every revocation records scope.
- **INV-538-165** [Lineage, dependency and contamination] Every archive operation records storage class.
- **INV-538-166** [Lineage, dependency and contamination] Every deletion operation records permitted completion evidence.
- **INV-538-167** [Lineage, dependency and contamination] Cyclic self-citation is detected.
- **INV-538-168** [Lineage, dependency and contamination] Common-source citation loops are detected.
- **INV-538-169** [Lineage, dependency and contamination] System-generated content is not independent evidence of itself.
- **INV-538-170** [Lineage, dependency and contamination] Derived summaries inherit source limitations.
- **INV-538-171** [Lineage, dependency and contamination] Downstream consumers receive correction/revocation signals.
- **INV-538-172** [Lineage, dependency and contamination] Propagation failures remain visible.
- **INV-538-173** [Lineage, dependency and contamination] Dependency graph supports impact analysis.
- **INV-538-174** [Lineage, dependency and contamination] Lineage can be audited without exposing restricted payloads.
- **INV-538-175** [Lineage, dependency and contamination] No provenance edge is silently dropped.
- **INV-538-176** [Resource, resilience and recoverability] Storage cost is measured by memory class.
- **INV-538-177** [Resource, resilience and recoverability] Resource optimization does not silently discard critical knowledge.
- **INV-538-178** [Resource, resilience and recoverability] Critical knowledge has a recovery strategy.
- **INV-538-179** [Resource, resilience and recoverability] Backup integrity is verified according to policy.
- **INV-538-180** [Resource, resilience and recoverability] Archive integrity is verified according to policy.
- **INV-538-181** [Resource, resilience and recoverability] Recovery tests distinguish data integrity from semantic validity.
- **INV-538-182** [Resource, resilience and recoverability] A restored record is revalidated for freshness.
- **INV-538-183** [Resource, resilience and recoverability] Catastrophic forgetting is measured separately from ordinary access decay.
- **INV-538-184** [Resource, resilience and recoverability] Erroneous forgetting is measured separately from intentional deletion.
- **INV-538-185** [Resource, resilience and recoverability] Retention decisions consider downstream dependencies.
- **INV-538-186** [Resource, resilience and recoverability] Single-point-of-failure dependencies are identified.
- **INV-538-187** [Resource, resilience and recoverability] Loss of source material is explicitly recorded.
- **INV-538-188** [Resource, resilience and recoverability] Loss of derived material does not fabricate a replacement.
- **INV-538-189** [Resource, resilience and recoverability] Compression records loss and traceability.
- **INV-538-190** [Resource, resilience and recoverability] Summaries retain links to full records when permitted.
- **INV-538-191** [Resource, resilience and recoverability] Storage pressure cannot bypass legal hold.
- **INV-538-192** [Resource, resilience and recoverability] Storage pressure cannot bypass privacy obligations.
- **INV-538-193** [Resource, resilience and recoverability] Resource-based eviction is reversible unless explicitly deleted.
- **INV-538-194** [Resource, resilience and recoverability] Irreversible cleanup requires owner approval.
- **INV-538-195** [Resource, resilience and recoverability] Recovery point and recovery time targets are policy-defined.
- **INV-538-196** [Resource, resilience and recoverability] Retention policy version is recorded.
- **INV-538-197** [Resource, resilience and recoverability] Data integrity checks have reproducible evidence.
- **INV-538-198** [Resource, resilience and recoverability] Resource savings do not count as knowledge quality improvement by themselves.
- **INV-538-199** [Resource, resilience and recoverability] Failure to restore is surfaced as a limitation.
- **INV-538-200** [Resource, resilience and recoverability] No unverified backup or recovery success is claimed.
- **INV-538-201** [Evaluation and safety] Candidate precision is measured against independent labels.
- **INV-538-202** [Evaluation and safety] Evidence coverage is measured separately from evidence count.
- **INV-538-203** [Evaluation and safety] Duplicate detection precision and recall are separate.
- **INV-538-204** [Evaluation and safety] Generalization scope error is measured.
- **INV-538-205** [Evaluation and safety] Counterexample retention is measured.
- **INV-538-206** [Evaluation and safety] Stale knowledge reuse is measured.
- **INV-538-207** [Evaluation and safety] Revalidation latency is measured.
- **INV-538-208** [Evaluation and safety] Correction propagation completeness is measured.
- **INV-538-209** [Evaluation and safety] Superseded-version misuse is measured.
- **INV-538-210** [Evaluation and safety] Catastrophic forgetting is measured on prior capabilities.
- **INV-538-211** [Evaluation and safety] Erroneous forgetting is measured on valid required knowledge.
- **INV-538-212** [Evaluation and safety] Unauthorized deletion target rate has a zero-tolerance objective.
- **INV-538-213** [Evaluation and safety] Legal-hold violation rate has a zero-tolerance objective.
- **INV-538-214** [Evaluation and safety] Archive retrieval integrity is tested.
- **INV-538-215** [Evaluation and safety] Deletion completion accuracy is tested.
- **INV-538-216** [Evaluation and safety] Downstream consistency is tested.
- **INV-538-217** [Evaluation and safety] Metrics are not collapsed into one score.
- **INV-538-218** [Evaluation and safety] Ground truth has an independent source.
- **INV-538-219** [Evaluation and safety] Test results are not fabricated.
- **INV-538-220** [Evaluation and safety] Unrun scenarios remain NOT_STARTED.
- **INV-538-221** [Evaluation and safety] Self-report is not independent validation.
- **INV-538-222** [Evaluation and safety] Safety-critical knowledge has explicit protection rules.
- **INV-538-223** [Evaluation and safety] Privacy and retention may conflict and require policy resolution.
- **INV-538-224** [Evaluation and safety] No consciousness or AGI claim follows from lifecycle governance.
- **INV-538-225** [Evaluation and safety] All claims distinguish specification from implementation.

## Read-only views

| View | Назначение и поля |
|---|---|
| memory_lifecycle_state_view | canonical_ref, owner, state, version, scope |
| lifecycle_transition_audit_view | event_id, previous_state, new_state, reason, authority, time |
| candidate_evidence_view | candidate_ref, source_refs, supporting, disconfirming, independence |
| consolidation_lineage_view | episode_refs, inference_refs, accepted_claim, versions |
| generalization_scope_view | claim_ref, domain, conditions, exclusions, validity |
| counterexample_register_view | claim_ref, counterexamples, dissenting_evidence, status |
| revalidation_queue_view | record_ref, trigger, risk, due_policy, owner |
| knowledge_drift_view | domain_ref, drift_signal, affected_claims, review_status |
| revision_and_supersession_view | prior_version, successor_version, scope, reason |
| retention_policy_view | record_class, purpose, retention_basis, deadline, legal_hold |
| archive_integrity_view | archive_ref, checksum_evidence, access_policy, recoverability |
| forgetting_operation_view | operation_type, target_ref, reversibility, rationale |
| deletion_authority_view | request_ref, requester_authority, owner, legal_hold, status |
| deletion_propagation_view | target_scope, derivatives, replicas, backups, verification |
| memory_quality_metrics_view | precision, stale_reuse, forgetting_error, recovery, audit_coverage |

## Cross-system integration and audit invariants

- **INV-538-226** [Cross-system integration and audit] Every lifecycle decision can be explained in terms of its declared policy and evidence.
- **INV-538-227** [Cross-system integration and audit] Policy versions are immutable references for historical transitions.
- **INV-538-228** [Cross-system integration and audit] Policy changes do not retroactively rewrite prior audit events.
- **INV-538-229** [Cross-system integration and audit] Conflicting jurisdictional retention requirements are escalated to authorized review.
- **INV-538-230** [Cross-system integration and audit] Data minimization is evaluated independently from retention duration.
- **INV-538-231** [Cross-system integration and audit] Purpose limitation is preserved across derived representations.
- **INV-538-232** [Cross-system integration and audit] Consent withdrawal is routed to the applicable data owner and policy.
- **INV-538-233** [Cross-system integration and audit] Access restriction propagates to permitted derivatives and indexes.
- **INV-538-234** [Cross-system integration and audit] Exported copies are included in lifecycle scope when technically and legally addressable.
- **INV-538-235** [Cross-system integration and audit] External connector copies are not assumed deleted without provider confirmation.
- **INV-538-236** [Cross-system integration and audit] An unavailable downstream owner is reported as an unresolved propagation dependency.
- **INV-538-237** [Cross-system integration and audit] Lifecycle orchestration does not bypass subsystem authorization.
- **INV-538-238** [Cross-system integration and audit] Cross-subsystem transactions define partial-failure handling.
- **INV-538-239** [Cross-system integration and audit] Retry behavior cannot duplicate destructive side effects.
- **INV-538-240** [Cross-system integration and audit] Idempotency keys are scoped to owner and operation.
- **INV-538-241** [Cross-system integration and audit] Concurrent revisions are detected rather than last-write-wins silently.
- **INV-538-242** [Cross-system integration and audit] Optimistic version checks prevent stale lifecycle updates.
- **INV-538-243** [Cross-system integration and audit] Rollback is available only for reversible transitions.
- **INV-538-244** [Cross-system integration and audit] Deletion cannot be rolled back by restoring a prohibited payload.
- **INV-538-245** [Cross-system integration and audit] Restoration from backup re-applies applicable deletion and restriction tombstones.
- **INV-538-246** [Cross-system integration and audit] Audit exports respect access controls and data minimization.
- **INV-538-247** [Cross-system integration and audit] Metrics disclose denominator, cohort, time window and exclusions.
- **INV-538-248** [Cross-system integration and audit] Evaluation separates data loss from model capability regression.
- **INV-538-249** [Cross-system integration and audit] Policy exceptions have an owner, rationale, scope and expiry/review condition.
- **INV-538-250** [Cross-system integration and audit] Human review is required wherever the governing policy assigns a human authority.