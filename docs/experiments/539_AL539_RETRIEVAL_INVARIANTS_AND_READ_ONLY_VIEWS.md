# AL-AR04-539 — Retrieval Invariants and Read-only Views

**Статус:** L1 proposed design contracts; not runtime-enforced.

## Invariants

- **INV-539-001** [Request and query integrity] Every retrieval request has a unique identifier.
- **INV-539-002** [Request and query integrity] The original user query is preserved unchanged.
- **INV-539-003** [Request and query integrity] Normalization is stored separately from the original query.
- **INV-539-004** [Request and query integrity] Query expansion never silently changes the requested intent.
- **INV-539-005** [Request and query integrity] Unknown query fields remain unknown.
- **INV-539-006** [Request and query integrity] Task context is explicitly referenced.
- **INV-539-007** [Request and query integrity] The requested knowledge type is explicit or marked unspecified.
- **INV-539-008** [Request and query integrity] Temporal constraints are explicit or marked unspecified.
- **INV-539-009** [Request and query integrity] Domain scope is explicit or marked unspecified.
- **INV-539-010** [Request and query integrity] Access purpose is declared where required.
- **INV-539-011** [Request and query integrity] Retrieval budget is explicit.
- **INV-539-012** [Request and query integrity] Stop conditions are recorded.
- **INV-539-013** [Request and query integrity] A query is not itself evidence for a retrieved claim.
- **INV-539-014** [Request and query integrity] A query rewrite does not overwrite the source request.
- **INV-539-015** [Request and query integrity] Ambiguous intent is preserved as ambiguity.
- **INV-539-016** [Request and query integrity] Multiple interpretations remain separate candidates.
- **INV-539-017** [Request and query integrity] Clarification is requested when ambiguity materially changes the answer.
- **INV-539-018** [Request and query integrity] Search failure in one channel is not reported as global absence.
- **INV-539-019** [Request and query integrity] Search coverage states which channels were executed.
- **INV-539-020** [Request and query integrity] Index and schema versions are recorded.
- **INV-539-021** [Request and query integrity] The retrieval request references its task owner.
- **INV-539-022** [Request and query integrity] Query logs follow AL-538 retention and minimization.
- **INV-539-023** [Request and query integrity] Retrieval cannot mutate canonical memory.
- **INV-539-024** [Request and query integrity] Retrieval cannot create a new cognitive identity.
- **INV-539-025** [Request and query integrity] ITHINK_NO_SIMPLIFICATION remains TRUE.
- **INV-539-026** [Canonical ownership and identity] Canonical entity identity remains owned by AL-055.
- **INV-539-027** [Canonical ownership and identity] World Model remains owned by AL-113.
- **INV-539-028** [Canonical ownership and identity] Semantic representations remain owned by AL-148.
- **INV-539-029** [Canonical ownership and identity] Evidence authority remains with AL-512/513.
- **INV-539-030** [Canonical ownership and identity] Conflict governance remains with AL-520/521.
- **INV-539-031** [Canonical ownership and identity] Learning remains coordinated by AL-528.
- **INV-539-032** [Canonical ownership and identity] Procedural skill ownership remains with AL-529.
- **INV-539-033** [Canonical ownership and identity] Goals and plans remain with AL-534.
- **INV-539-034** [Canonical ownership and identity] Metacognitive uncertainty remains with AL-535.
- **INV-539-035** [Canonical ownership and identity] Attention budget remains with AL-536.
- **INV-539-036** [Canonical ownership and identity] Working representations remain with AL-537.
- **INV-539-037** [Canonical ownership and identity] Lifecycle and freshness remain with AL-538.
- **INV-539-038** [Canonical ownership and identity] AL-539 does not create a second canonical knowledge graph.
- **INV-539-039** [Canonical ownership and identity] AL-539 does not create a second long-term memory.
- **INV-539-040** [Canonical ownership and identity] Search indexes are derived projections.
- **INV-539-041** [Canonical ownership and identity] Every indexed item points to a canonical owner.
- **INV-539-042** [Canonical ownership and identity] Every result exposes its canonical reference when permitted.
- **INV-539-043** [Canonical ownership and identity] Aliases do not create new entity identities.
- **INV-539-044** [Canonical ownership and identity] Entity ambiguity is not resolved by string similarity alone.
- **INV-539-045** [Canonical ownership and identity] Distinct episodes are not merged because they share entities.
- **INV-539-046** [Canonical ownership and identity] Distinct versions are not merged by deduplication.
- **INV-539-047** [Canonical ownership and identity] Canonical owners can invalidate derived indexes.
- **INV-539-048** [Canonical ownership and identity] Index rebuilds preserve canonical references.
- **INV-539-049** [Canonical ownership and identity] No hidden parallel ontology is introduced.
- **INV-539-050** [Canonical ownership and identity] Read-only retrieval views cannot mutate source records.
- **INV-539-051** [Cue and query processing] Cue extraction retains the original span or source location.
- **INV-539-052** [Cue and query processing] Entity cues are typed where possible.
- **INV-539-053** [Cue and query processing] Attribute cues are distinguished from entity cues.
- **INV-539-054** [Cue and query processing] Relation cues preserve direction.
- **INV-539-055** [Cue and query processing] Temporal cues distinguish event and validity time.
- **INV-539-056** [Cue and query processing] Negation is preserved in query interpretation.
- **INV-539-057** [Cue and query processing] Quantifiers and scope restrictions are preserved.
- **INV-539-058** [Cue and query processing] Units and numeric constraints are preserved.
- **INV-539-059** [Cue and query processing] Rare technical identifiers receive lexical retrieval.
- **INV-539-060** [Cue and query processing] Synonyms are expansions, not replacements.
- **INV-539-061** [Cue and query processing] Morphological normalization preserves exact identifiers.
- **INV-539-062** [Cue and query processing] Paraphrase generation preserves polarity.
- **INV-539-063** [Cue and query processing] Alternative query formulations remain auditable.
- **INV-539-064** [Cue and query processing] Query expansions are not counted as independent evidence.
- **INV-539-065** [Cue and query processing] Cue distinctiveness is assessed.
- **INV-539-066** [Cue and query processing] Cue overload is detectable.
- **INV-539-067** [Cue and query processing] Overly broad cues trigger narrowing or clarification.
- **INV-539-068** [Cue and query processing] Distractor candidates remain distinguishable.
- **INV-539-069** [Cue and query processing] A cue-target match is not a truth judgement.
- **INV-539-070** [Cue and query processing] Semantic similarity is not entity identity.
- **INV-539-071** [Cue and query processing] Embedding similarity is not causal evidence.
- **INV-539-072** [Cue and query processing] A missing exact phrase does not imply missing concept.
- **INV-539-073** [Cue and query processing] Multilingual aliases preserve source language metadata.
- **INV-539-074** [Cue and query processing] Code and standards identifiers preserve punctuation where meaningful.
- **INV-539-075** [Cue and query processing] Query decomposition preserves dependencies between subquestions.
- **INV-539-076** [Multi-channel retrieval] Lexical retrieval can run independently of semantic retrieval.
- **INV-539-077** [Multi-channel retrieval] Semantic retrieval can return candidates without asserting equivalence.
- **INV-539-078** [Multi-channel retrieval] Entity retrieval uses canonical identifiers.
- **INV-539-079** [Multi-channel retrieval] Relational retrieval uses typed edges.
- **INV-539-080** [Multi-channel retrieval] Temporal retrieval distinguishes event time from record time.
- **INV-539-081** [Multi-channel retrieval] Validity time is checked separately from retrieval time.
- **INV-539-082** [Multi-channel retrieval] Causal retrieval distinguishes cause from correlation.
- **INV-539-083** [Multi-channel retrieval] Episodic retrieval uses contextual bindings.
- **INV-539-084** [Multi-channel retrieval] Procedural retrieval includes preconditions.
- **INV-539-085** [Multi-channel retrieval] Analogical retrieval compares structure, not only vocabulary.
- **INV-539-086** [Multi-channel retrieval] Cross-modal retrieval retains source modality references.
- **INV-539-087** [Multi-channel retrieval] Each candidate records the channel that found it.
- **INV-539-088** [Multi-channel retrieval] Channel-specific scores are not silently conflated.
- **INV-539-089** [Multi-channel retrieval] A result found by multiple channels remains one canonical record.
- **INV-539-090** [Multi-channel retrieval] Channel agreement is not independent source corroboration.
- **INV-539-091** [Multi-channel retrieval] Channel disagreement is retained for reranking.
- **INV-539-092** [Multi-channel retrieval] Empty channel output is recorded accurately.
- **INV-539-093** [Multi-channel retrieval] Unavailable channels are not represented as executed.
- **INV-539-094** [Multi-channel retrieval] Channel fallback is explicit.
- **INV-539-095** [Multi-channel retrieval] Index version is recorded per channel.
- **INV-539-096** [Multi-channel retrieval] Channel latency and cost can be measured separately.
- **INV-539-097** [Multi-channel retrieval] Graph paths preserve edge type and direction.
- **INV-539-098** [Multi-channel retrieval] Graph paths preserve temporal validity.
- **INV-539-099** [Multi-channel retrieval] Long paths expose semantic drift risk.
- **INV-539-100** [Multi-channel retrieval] Search fan-out is bounded by policy.
- **INV-539-101** [Associative expansion and graph traversal] Every expansion step records its parent cue or node.
- **INV-539-102** [Associative expansion and graph traversal] Every expansion step records edge type.
- **INV-539-103** [Associative expansion and graph traversal] Every expansion step records edge direction.
- **INV-539-104** [Associative expansion and graph traversal] Every expansion step records canonical source reference.
- **INV-539-105** [Associative expansion and graph traversal] Every expansion step records its rationale.
- **INV-539-106** [Associative expansion and graph traversal] Every expansion step checks access policy.
- **INV-539-107** [Associative expansion and graph traversal] Every expansion step checks temporal scope.
- **INV-539-108** [Associative expansion and graph traversal] Cycles are detected.
- **INV-539-109** [Associative expansion and graph traversal] Repeated canonical nodes are not repeatedly emitted as new facts.
- **INV-539-110** [Associative expansion and graph traversal] Traversal depth is bounded.
- **INV-539-111** [Associative expansion and graph traversal] Traversal breadth is bounded.
- **INV-539-112** [Associative expansion and graph traversal] Expansion budget is task-dependent.
- **INV-539-113** [Associative expansion and graph traversal] Hub popularity alone does not establish relevance.
- **INV-539-114** [Associative expansion and graph traversal] High-degree nodes do not bypass task relevance.
- **INV-539-115** [Associative expansion and graph traversal] Weak associations are labeled as weak associations.
- **INV-539-116** [Associative expansion and graph traversal] Association is not evidence.
- **INV-539-117** [Associative expansion and graph traversal] Co-occurrence is not causation.
- **INV-539-118** [Associative expansion and graph traversal] Relational path composition preserves intermediate nodes.
- **INV-539-119** [Associative expansion and graph traversal] Unknown edge semantics stop or qualify traversal.
- **INV-539-120** [Associative expansion and graph traversal] Path truncation is disclosed.
- **INV-539-121** [Associative expansion and graph traversal] Expansion does not mutate graph edges.
- **INV-539-122** [Associative expansion and graph traversal] Expansion cannot promote a hypothesis to fact.
- **INV-539-123** [Associative expansion and graph traversal] Expansion tracks marginal utility.
- **INV-539-124** [Associative expansion and graph traversal] Expansion stops when noise dominates utility.
- **INV-539-125** [Associative expansion and graph traversal] Unresolved graph conflicts remain visible.
- **INV-539-126** [Ranking, fusion and deduplication] Relevance is distinct from truth.
- **INV-539-127** [Ranking, fusion and deduplication] Freshness is distinct from relevance.
- **INV-539-128** [Ranking, fusion and deduplication] Evidence strength is distinct from similarity.
- **INV-539-129** [Ranking, fusion and deduplication] Access eligibility is a hard constraint, not a relevance bonus.
- **INV-539-130** [Ranking, fusion and deduplication] Task scope affects ranking transparently.
- **INV-539-131** [Ranking, fusion and deduplication] Temporal validity affects ranking transparently.
- **INV-539-132** [Ranking, fusion and deduplication] Channel scores remain inspectable.
- **INV-539-133** [Ranking, fusion and deduplication] Fusion policy version is recorded.
- **INV-539-134** [Ranking, fusion and deduplication] Fusion does not count channel duplicates as multiple sources.
- **INV-539-135** [Ranking, fusion and deduplication] Canonical duplicate records are deduplicated.
- **INV-539-136** [Ranking, fusion and deduplication] Different episodes remain distinct.
- **INV-539-137** [Ranking, fusion and deduplication] Different versions remain distinct.
- **INV-539-138** [Ranking, fusion and deduplication] Different entities remain distinct.
- **INV-539-139** [Ranking, fusion and deduplication] Conflicting candidates are not averaged into one assertion.
- **INV-539-140** [Ranking, fusion and deduplication] Reranking can use explicit user/task constraints.
- **INV-539-141** [Ranking, fusion and deduplication] Ranking exposes major inclusion factors.
- **INV-539-142** [Ranking, fusion and deduplication] Exclusion reasons are available where permitted.
- **INV-539-143** [Ranking, fusion and deduplication] Low score does not prove falsehood.
- **INV-539-144** [Ranking, fusion and deduplication] High score does not prove truth.
- **INV-539-145** [Ranking, fusion and deduplication] A single aggregate score does not replace evidence review.
- **INV-539-146** [Ranking, fusion and deduplication] Counterevidence candidates can be ranked and retrieved.
- **INV-539-147** [Ranking, fusion and deduplication] Negative constraints are preserved.
- **INV-539-148** [Ranking, fusion and deduplication] Ranking is reproducible against recorded index versions.
- **INV-539-149** [Ranking, fusion and deduplication] Tie-breaking is deterministic or disclosed as variable.
- **INV-539-150** [Ranking, fusion and deduplication] Reranking does not alter source truth status.
- **INV-539-151** [Context, time and analogy] Event time is not conflated with record time.
- **INV-539-152** [Context, time and analogy] Record time is not conflated with validity time.
- **INV-539-153** [Context, time and analogy] Retrieval time is recorded separately.
- **INV-539-154** [Context, time and analogy] Context reconstruction uses recorded bindings.
- **INV-539-155** [Context, time and analogy] Missing context is not fabricated.
- **INV-539-156** [Context, time and analogy] Context mismatch is exposed.
- **INV-539-157** [Context, time and analogy] Episodic and semantic records remain distinct.
- **INV-539-158** [Context, time and analogy] Detailed episode recall links to the original record.
- **INV-539-159** [Context, time and analogy] Gist summaries link to detailed records where permitted.
- **INV-539-160** [Context, time and analogy] Analogy declares source and target domains.
- **INV-539-161** [Context, time and analogy] Analogy declares mapped elements.
- **INV-539-162** [Context, time and analogy] Analogy declares mapped relations.
- **INV-539-163** [Context, time and analogy] Analogy declares material differences.
- **INV-539-164** [Context, time and analogy] Analogy declares missing components.
- **INV-539-165** [Context, time and analogy] Analogy declares transfer boundaries.
- **INV-539-166** [Context, time and analogy] Surface resemblance alone is insufficient for transfer.
- **INV-539-167** [Context, time and analogy] Domain-specific constraints are checked before transfer.
- **INV-539-168** [Context, time and analogy] Causal analogy is labeled as hypothesis unless evidenced.
- **INV-539-169** [Context, time and analogy] Procedural analogy checks preconditions and safety constraints.
- **INV-539-170** [Context, time and analogy] Cross-modal transformations retain source references.
- **INV-539-171** [Context, time and analogy] Transcription does not replace audio source.
- **INV-539-172** [Context, time and analogy] Image caption does not replace image source.
- **INV-539-173** [Context, time and analogy] Geometry summary does not replace source model.
- **INV-539-174** [Context, time and analogy] Temporal sequence order is preserved.
- **INV-539-175** [Context, time and analogy] Context uncertainty is carried into result.
- **INV-539-176** [Evidence, lifecycle and epistemic status] Every result retains provenance reference.
- **INV-539-177** [Evidence, lifecycle and epistemic status] Evidence references remain linked to canonical owners.
- **INV-539-178** [Evidence, lifecycle and epistemic status] Supporting evidence is distinct from disconfirming evidence.
- **INV-539-179** [Evidence, lifecycle and epistemic status] Counterexamples can be retrieved.
- **INV-539-180** [Evidence, lifecycle and epistemic status] Alternative hypotheses can be retrieved.
- **INV-539-181** [Evidence, lifecycle and epistemic status] Epistemic status is returned with the candidate.
- **INV-539-182** [Evidence, lifecycle and epistemic status] Uncertainty is returned with the candidate.
- **INV-539-183** [Evidence, lifecycle and epistemic status] Superseded status is surfaced.
- **INV-539-184** [Evidence, lifecycle and epistemic status] Revoked status is surfaced.
- **INV-539-185** [Evidence, lifecycle and epistemic status] Needs-revalidation status is surfaced.
- **INV-539-186** [Evidence, lifecycle and epistemic status] Archived status is surfaced where access permits.
- **INV-539-187** [Evidence, lifecycle and epistemic status] Restricted status is enforced before content disclosure.
- **INV-539-188** [Evidence, lifecycle and epistemic status] Expired validity is not hidden.
- **INV-539-189** [Evidence, lifecycle and epistemic status] Stale result is not presented as current fact.
- **INV-539-190** [Evidence, lifecycle and epistemic status] Retrieval does not update AL-538 lifecycle state.
- **INV-539-191** [Evidence, lifecycle and epistemic status] Retrieval does not consolidate a candidate.
- **INV-539-192** [Evidence, lifecycle and epistemic status] Repeated retrieval does not strengthen evidence automatically.
- **INV-539-193** [Evidence, lifecycle and epistemic status] Self-generated result is not independent corroboration.
- **INV-539-194** [Evidence, lifecycle and epistemic status] Conflict is not silently resolved by ranking.
- **INV-539-195** [Evidence, lifecycle and epistemic status] Unknown evidence remains unknown.
- **INV-539-196** [Evidence, lifecycle and epistemic status] Relevance cannot override revocation.
- **INV-539-197** [Evidence, lifecycle and epistemic status] Source reliability is not inferred from search rank.
- **INV-539-198** [Evidence, lifecycle and epistemic status] A claim is not detached from its scope.
- **INV-539-199** [Evidence, lifecycle and epistemic status] A result can be relevant but unusable.
- **INV-539-200** [Evidence, lifecycle and epistemic status] Evidence gaps are disclosed.
- **INV-539-201** [Safety, stopping and evaluation] Access control is checked before content disclosure.
- **INV-539-202** [Safety, stopping and evaluation] Access control is checked during graph expansion.
- **INV-539-203** [Safety, stopping and evaluation] Restricted snippets do not leak content.
- **INV-539-204** [Safety, stopping and evaluation] Restricted entity names are not leaked without permission.
- **INV-539-205** [Safety, stopping and evaluation] Derived indexes obey source access changes.
- **INV-539-206** [Safety, stopping and evaluation] Retrieval logs are minimized.
- **INV-539-207** [Safety, stopping and evaluation] Retrieval logs follow retention policy.
- **INV-539-208** [Safety, stopping and evaluation] Budget exhaustion is disclosed.
- **INV-539-209** [Safety, stopping and evaluation] Stopping reason is recorded.
- **INV-539-210** [Safety, stopping and evaluation] Marginal utility can be measured per expansion step.
- **INV-539-211** [Safety, stopping and evaluation] Search noise can trigger early stop.
- **INV-539-212** [Safety, stopping and evaluation] Insufficient evidence triggers abstention or qualification.
- **INV-539-213** [Safety, stopping and evaluation] Ambiguous identity can trigger clarification.
- **INV-539-214** [Safety, stopping and evaluation] No-result response states search coverage.
- **INV-539-215** [Safety, stopping and evaluation] A retrieval explanation matches actual executed paths.
- **INV-539-216** [Safety, stopping and evaluation] Evaluation uses independent ground truth.
- **INV-539-217** [Safety, stopping and evaluation] Precision and recall are measured separately.
- **INV-539-218** [Safety, stopping and evaluation] Temporal validity accuracy is measured.
- **INV-539-219** [Safety, stopping and evaluation] Entity resolution accuracy is measured.
- **INV-539-220** [Safety, stopping and evaluation] Counterexample retrieval recall is measured.
- **INV-539-221** [Safety, stopping and evaluation] Unsupported assertion rate is measured.
- **INV-539-222** [Safety, stopping and evaluation] Access-control leakage has zero-tolerance objective.
- **INV-539-223** [Safety, stopping and evaluation] Unexecuted validation remains NOT_STARTED.
- **INV-539-224** [Safety, stopping and evaluation] Runtime success is not claimed by specification alone.
- **INV-539-225** [Safety, stopping and evaluation] No consciousness or AGI claim follows from retrieval design.

## Read-only views

| View | Назначение и поля |
|---|---|
| retrieval_request_view | request_id, original_query, normalized_query, task_ref, budget |
| retrieval_cue_view | cue_ref, source_span, cue_type, entity_candidates, ambiguity |
| retrieval_channel_execution_view | channel, index_version, status, latency, result_count |
| associative_expansion_view | parent_ref, target_ref, edge_type, depth, rationale, access_status |
| retrieval_candidate_view | canonical_ref, owner, type, channels, relevance_signals |
| candidate_competition_view | candidates, ambiguity, distractors, tie_status |
| retrieval_fusion_view | channel_scores, fusion_policy, duplicate_resolution |
| temporal_context_recall_view | event_time, record_time, validity_time, retrieval_time |
| analogy_mapping_view | source_domain, target_domain, mapped_relations, differences, limits |
| evidence_and_counterexample_view | supporting, disconfirming, counterexamples, provenance |
| lifecycle_eligibility_view | active, stale, superseded, revoked, archived, restricted |
| retrieval_explanation_view | cues, paths, filters, inclusion_exclusion_reasons |
| retrieval_stop_view | stop_reason, coverage, budget_used, marginal_utility |
| retrieval_quality_metrics_view | precision, recall, freshness, access_leakage, latency |
| retrieval_audit_view | request_id, policy_versions, index_versions, outcome, audit_refs |

## Cross-owner integration and operational invariants

- **INV-539-226** [Cross-owner integration and operations] Retrieval never writes lifecycle state in AL-538.
- **INV-539-227** [Cross-owner integration and operations] Revalidation requests are routed to AL-538 owner contracts.
- **INV-539-228** [Cross-owner integration and operations] Task completion criteria are obtained from AL-534 rather than inferred from ranking.
- **INV-539-229** [Cross-owner integration and operations] Attention budget changes are coordinated with AL-536.
- **INV-539-230** [Cross-owner integration and operations] Working-set insertion is coordinated with AL-537.
- **INV-539-231** [Cross-owner integration and operations] Metacognitive abstention is coordinated with AL-535.
- **INV-539-232** [Cross-owner integration and operations] Retrieved learning candidates are routed to AL-528 without automatic acceptance.
- **INV-539-233** [Cross-owner integration and operations] Retrieved procedures preserve AL-529 preconditions and skill version.
- **INV-539-234** [Cross-owner integration and operations] Evidence verification follows AL-512/513 contracts.
- **INV-539-235** [Cross-owner integration and operations] Conflict handling follows AL-520/521 contracts.
- **INV-539-236** [Cross-owner integration and operations] Entity merges are never performed by retrieval orchestration.
- **INV-539-237** [Cross-owner integration and operations] World Model updates are never performed by retrieval orchestration.
- **INV-539-238** [Cross-owner integration and operations] Search index refresh does not imply canonical knowledge revision.
- **INV-539-239** [Cross-owner integration and operations] Access policy changes invalidate affected derived retrieval caches.
- **INV-539-240** [Cross-owner integration and operations] Cache invalidation failures remain observable.
- **INV-539-241** [Cross-owner integration and operations] Concurrent index versions are not silently mixed in one ranking run.
- **INV-539-242** [Cross-owner integration and operations] Partial channel failure is represented in the result contract.
- **INV-539-243** [Cross-owner integration and operations] Timeout does not convert an unexecuted channel into a negative result.
- **INV-539-244** [Cross-owner integration and operations] External search results remain separate from internal canonical memory.
- **INV-539-245** [Cross-owner integration and operations] External source capture retains license and provenance metadata where available.
- **INV-539-246** [Cross-owner integration and operations] User corrections to a retrieval result are not accepted as fact without review.
- **INV-539-247** [Cross-owner integration and operations] Retrieval explanations disclose material uncertainty and channel limitations.
- **INV-539-248** [Cross-owner integration and operations] Audit records do not unnecessarily retain sensitive query payloads.
- **INV-539-249** [Cross-owner integration and operations] System performance optimization cannot bypass access or lifecycle checks.
- **INV-539-250** [Cross-owner integration and operations] All derived representations remain rebuildable from permitted canonical sources.