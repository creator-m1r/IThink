# AL-AR04-606 — Unified Cognitive Argument Revision Synchronization, Dialogue Reference Continuity and Stale-Session Containment

**Family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-605, stacked on Draft PR #372.  
**Status:** L1 documentary architecture specification; no runtime implementation or empirical execution is claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model. Internal skills and workers are coordinated operations of the same identity; external participants remain external identities.

## 1. Purpose

AL-606 defines the bounded synchronization contract required when a canonical argument case changes while one or more dialogue sessions still refer to its previous revision. It preserves the exact historical relationship between an argument revision, the participant moves made against that revision, and the obligations that were opened from those moves. It then determines which references remain usable, which require explicit re-confirmation, which are superseded or invalidated, and which cannot be resolved from available owner evidence.

The problem is not merely version numbering. A revision can preserve an identifier while changing its meaning; split one premise into several; merge premises; narrow scope; replace a warrant; withdraw a claim; or alter the purpose for which the argument was constructed. A dialogue response, concession or challenge attached to the earlier object cannot silently migrate to the revised object.

**Central rule:** historical dialogue remains bound to the exact argument revision that participants encountered. Any continuation on a newer revision requires an explicit, traceable continuity decision and, where substantive participant positions are affected, an explicit participant action.

## 2. Strict ownership boundaries and non-duplication

- **AL-603** owns canonical argument cases, claim/premise/warrant/qualifier/assumption/defeater content, argument revision semantics, node lineage and argument closure.
- **AL-605** owns dialogue sessions, participant identities, procedural roles, move ledgers, commitments as public conversational positions, response obligations, branches, moderation, closure and session replay.
- **AL-604** owns semantic-preserving interchange envelopes and typed cross-owner artifact transport.
- **AL-600** owns knowledge revision and dependency-impact policy outside the narrow dialogue-reference synchronization contract.
- **AL-435** owns epistemic claim identity and status; **AL-479/520** own evidence appraisal and synthesis.
- **AL-521** owns contradiction episodes; **AL-049** owns independent verification and assurance; **AL-356** owns broad end-to-end execution conformance audit.
- **AL-068** owns durable disagreement/history storage; AL-606 does not write memory directly.

AL-606 owns only the synchronization boundary between a canonical AL-603 revision and AL-605 dialogue references: owner-revision pinning, change-impact mapping, reference continuity classification, stale-reference containment, notice/acknowledgement routing, obligation disposition, continuation references, concurrency handling, recovery and a bounded continuity receipt.

AL-606 MUST NOT create a second argument graph, dialogue ledger, evidence repository, provenance database, revision authority, semantic diff engine, participant identity store, truth evaluator, proof checker, consensus mechanism, memory writer, general workflow auditor or action-authorization path. It MUST NOT edit AL-603 nodes or AL-605 moves. All content and session state remain at their canonical owners.

## 3. Normative semantic distinctions

1. **Revision identity is not content equality.** Equal identifiers do not prove unchanged meaning; different identifiers do not by themselves prove substantive change.
2. **Historical validity is not current applicability.** A statement can remain a valid record of what was said about V1 while no longer applying to V2.
3. **Reference continuity is not semantic continuity.** A stable pointer must not be interpreted as proof that the proposition, scope or warrant remained unchanged.
4. **Notice delivery is not acknowledgement.** Acknowledgement of receipt is not agreement with a revised argument.
5. **Participant position is not private belief.** Only explicit, attributable conversational moves are recorded.
6. **No response is not affirmation.** Silence, timeout, withdrawal, access failure and refusal remain distinct.
7. **Unknown impact is not no impact.** Missing lineage or inaccessible owner records block optimistic carry-forward.
8. **A correction is not a local reinterpretation.** Only the canonical owner may issue authoritative revision mappings.
9. **Concurrency is not ordered by wall-clock alone.** Causal tokens and owner receipts take precedence; ambiguous ordering remains unknown.
10. **Procedural continuity is not truth, proof, evidence quality, epistemic acceptance, consensus or permission to act.**

## 4. Continuity lifecycle

The continuity case uses explicit states: CREATED, OWNERS_RESOLVED, SOURCE_PINNED, SESSION_PINNED, IMPACT_ANALYSIS, NOTICE_PENDING, AWAITING_ACKNOWLEDGEMENT, OBLIGATIONS_RECONCILING, CONTINUATION_PENDING, EXPORT_PENDING, CONTINUITY_COMPLETE, PARTIALLY_COMPLETE, SUSPENDED, OWNER_REVIEW_REQUIRED, CANCELLED and REFUSED. Every transition records the prior state, triggering owner event, exact revision pins, actor/authority, policy version and receipt. There is no generic PASS or ACCEPTED state.

## 5. Normative data contracts

- **ContinuityCaseHeader:** continuity_case_id, argument_case_ref, source_revision_ref, trigger_event_ref, initiating_task_ref, creation_event, state, policy_version and idempotency_key.
- **OwnerRevisionPin:** canonical_owner, object_ref, revision_ref, owner_receipt_ref, digest_if_supplied, observed_at and retrieval_status.
- **DialogueCheckpointPin:** session_ref, checkpoint_ref, session_revision, protocol_profile/version, event_ledger_head, open_obligation_refs and branch_refs.
- **ReferenceManifestEntry:** reference_id, source_owner, source_revision, target_owner, target_object_ref, target_node_ref, reference_role, exact_scope, provenance_ref and access_class.
- **RevisionChangeManifest:** owner_revision_event_ref, old_revision_ref, new_revision_ref, owner_declared_change_type, changed_node_refs, scope_change, applicability_change, metadata_change and unknown_fields.
- **NodeLineageMapping:** old_node_ref, new_node_refs[], mapping_type (PRESERVED, REPLACED, SPLIT, MERGED, REMOVED, ADDED, UNKNOWN), owner_receipt_ref and mapping_scope.
- **ContinuityDecision:** reference_ref, disposition, rationale_ref, evidence_refs, affected_obligations[], participant_action_required, source_revision_ref and target_revision_ref.
- **ParticipantContinuityEvent:** participant_ref, old_position_ref, new_revision_ref, action (REAFFIRM, QUALIFY, WITHDRAW, REJECT_MAPPING, DEFER, UNKNOWN), timestamp/order token and consent/access context.
- **ObligationDisposition:** old_obligation_ref, disposition, target_reference_ref, due_policy, owner_decision_ref and unresolved_reason.
- **ContinuityReceipt:** source/target pins, impact manifest, per-reference decisions, notices, acknowledgements, obligation dispositions, branch references, export receipt, unresolved items, closure class and explicit non-claims.

These are typed synchronization envelopes and references, not new canonical stores. Persistent history is owned by AL-605/AL-068 under their respective policies.

## 6. Thirty-six detailed procedures

### AL606.01 — Establish a revision-continuity case

**Purpose:** Create a bounded synchronization case for one canonical argument revision and the dialogue sessions that reference it; do not create a second argument or session.

**Inputs:** Triggering owner revision event, argument-case ID, source revision, known session references, initiating task, idempotency key.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Immutable continuity-case header and receipt.

**Failure and recovery:** Unknown owner, stale source reference, unauthorized trigger, or conflicting idempotency key blocks case creation.

**Verification obligation:** Replay the trigger and verify one case ID and no mutation of AL-603 or AL-605 data.

### AL606.02 — Resolve canonical owners and authority boundaries

**Purpose:** Identify which owner controls each object and each permitted transition.

**Inputs:** Argument-case reference, dialogue-session references, owner registry, permission and delegation records.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Owner-authority map.

**Failure and recovery:** Missing or ambiguous ownership blocks all writes and yields an explicit unresolved-owner record.

**Verification obligation:** Attempt writes against each non-owned object and verify denial.

### AL606.03 — Pin the exact source argument revision

**Purpose:** Bind every continuity decision to an immutable AL-603 revision identity.

**Inputs:** Argument-case ID, source revision ID, owner revision receipt, content digest where supplied.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Source argument revision pin.

**Failure and recovery:** Missing digest or revision token is recorded as unavailable; no synthetic version is created.

**Verification obligation:** Change display text while keeping the revision pointer and verify the pin remains exact.

### AL606.04 — Pin the dialogue session checkpoint

**Purpose:** Capture the exact AL-605 state against which the revision impact will be evaluated.

**Inputs:** Session ID, checkpoint ID, session revision, protocol profile/version, event-ledger head.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Dialogue checkpoint pin.

**Failure and recovery:** Unverifiable or divergent checkpoint suspends impact decisions for that session.

**Verification obligation:** Replay the same checkpoint reference and compare its owner-provided digest and open obligations.

### AL606.05 — Build the cross-owner reference manifest

**Purpose:** Enumerate references between the argument revision and dialogue session without duplicating either graph.

**Inputs:** Pinned argument revision, pinned session checkpoint, canonical link references, access scope.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Reference manifest with owner-native pointers.

**Failure and recovery:** Incomplete or inaccessible references remain explicitly unresolved; no guessed pointer substitution.

**Verification obligation:** Compare the manifest with both owners' authoritative exports and enumerate every discrepancy.

### AL606.06 — Detect and authenticate a revision event

**Purpose:** Distinguish a genuine owner-issued revision from a message, draft, duplicate notification or untrusted assertion.

**Inputs:** Revision event, owner identity, event signature/receipt, source and target revision IDs.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Authenticated revision-event record.

**Failure and recovery:** Unverifiable, out-of-order or conflicting event is quarantined from synchronization.

**Verification obligation:** Inject forged, duplicated and delayed revision notifications and verify only authenticated events advance the case.

### AL606.07 — Classify the revision change without judging its truth

**Purpose:** Describe the owner-declared change dimensions and keep epistemic appraisal with the owner.

**Inputs:** Authenticated revision event, AL-603 change manifest, prior and target revision metadata.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Typed revision-change classification.

**Failure and recovery:** Missing or opaque change detail is UNKNOWN, not UNCHANGED.

**Verification obligation:** Verify metadata-only and substantive revisions remain distinguishable.

### AL606.08 — Resolve changed canonical nodes

**Purpose:** Map old and new AL-603 node identities through the owner-provided revision lineage.

**Inputs:** Revision change manifest, old/new node IDs, AL-603 lineage receipt.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Canonical node lineage map.

**Failure and recovery:** Missing lineage or ambiguous split/merge prevents automatic continuity.

**Verification obligation:** Test one-to-one, one-to-many, many-to-one, deletion and unknown mappings.

### AL606.09 — Resolve impacted dialogue references

**Purpose:** Find every AL-605 move and obligation that points to a changed or removed canonical node.

**Inputs:** Reference manifest, node lineage map, session checkpoint and move ledger references.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Session-reference impact set.

**Failure and recovery:** Unresolvable references remain UNKNOWN and affected operations are suspended.

**Verification obligation:** Verify no unrelated session or node is included by fuzzy text matching.

### AL606.10 — Assign a bounded continuity disposition

**Purpose:** Choose a procedural disposition for each reference without carrying semantic conclusions forward.

**Inputs:** Impact set, change category, lineage mapping, session purpose and policy profile.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Per-reference continuity decision.

**Failure and recovery:** Insufficient evidence yields UNKNOWN_IMPACT or OWNER_REVIEW_REQUIRED, never an optimistic carry-forward.

**Verification obligation:** Check each disposition against its required evidence and permitted downstream effects.

### AL606.11 — Preserve historical revision identity

**Purpose:** Keep all prior moves and commitments bound to the exact revision originally discussed.

**Inputs:** Old revision pin, event ledger, historical reference bindings, retention policy.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Historical continuity record.

**Failure and recovery:** Unavailable historical payload is marked unavailable; a reconstructed paraphrase cannot replace it.

**Verification obligation:** Compare historical transcript and bindings before and after revision synchronization.

### AL606.12 — Issue a revision-impact notice

**Purpose:** Notify authorized session participants that a referenced argument revision changed, with a precise impact scope.

**Inputs:** Authenticated revision event, impact set, participant access policy, notification contract.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Revision-impact notice and delivery ledger.

**Failure and recovery:** Delivery failure remains pending; sending a notice is not acknowledgement.

**Verification obligation:** Verify each notice is tied to one revision event and recipient authorization.

### AL606.13 — Suspend only affected response obligations

**Purpose:** Prevent responses to invalidated references while preserving unaffected discussion.

**Inputs:** Impact decisions, AL-605 obligation ledger, due policy, session checkpoint.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Obligation disposition events.

**Failure and recovery:** Ambiguous impact suspends the minimum safe scope and records why; never silently cancel an obligation.

**Verification obligation:** Verify unaffected obligations remain active and affected ones cannot be falsely discharged.

### AL606.14 — Allow unaffected obligations to continue

**Purpose:** Avoid freezing an entire dialogue when only a bounded subset of references changed.

**Inputs:** Impact decisions, obligation ledger, dependency references, session policy.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Unchanged-obligation continuation receipt.

**Failure and recovery:** Incomplete dependency coverage prevents the unaffected classification.

**Verification obligation:** Inject hidden and transitive dependencies and verify conservative suspension.

### AL606.15 — Revalidate a reference against the target revision

**Purpose:** Confirm that an existing reference still denotes the same owner-defined object in the new revision.

**Inputs:** Old/new node lineage map, target revision, reference scope and owner receipt.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Reference revalidation receipt.

**Failure and recovery:** No owner mapping, changed scope or incompatible node type prevents continuity.

**Verification obligation:** Test unchanged node, same ID with changed content, replaced ID and scope narrowing.

### AL606.16 — Create a revision-specific dialogue continuation

**Purpose:** Start or resume discussion on the new revision without rewriting the historical session.

**Inputs:** Target argument revision, AL-605 session policy, participant permissions, continuity decisions.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** New revision-bound session issue or continuation reference.

**Failure and recovery:** If AL-605 cannot create a safe continuation, keep the old session suspended and refer to owner/human review.

**Verification obligation:** Verify the new issue points to target revision while the old issue remains immutable.

### AL606.17 — Carry forward participant positions only by explicit mapping

**Purpose:** Prevent old statements from being silently treated as positions on revised premises.

**Inputs:** Historical position events, node lineage map, participant identity and consent, target revision.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Participant position-continuity events.

**Failure and recovery:** No response or ambiguous response leaves the new position UNKNOWN; no automatic affirmation.

**Verification obligation:** Verify a position on V1 is never represented as a position on V2 without an explicit event.

### AL606.18 — Reconfirm concessions and retractions on changed scope

**Purpose:** Prevent a concession or retraction from expanding beyond its original proposition or surviving a material change by assumption.

**Inputs:** Concession/retraction events, target node lineage, scope/condition changes, participant response.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Scoped concession-continuity record.

**Failure and recovery:** Materially changed proposition, qualifier or scope blocks automatic carry-forward.

**Verification obligation:** Test concession to premise, conclusion, qualifier and a node split into multiple successors.

### AL606.19 — Rebind challenges and rebuttal targets

**Purpose:** Ensure challenges remain attached to the exact premise, warrant, backing or claim they originally targeted.

**Inputs:** Challenge move, target node lineage, AL-603 argument revision, AL-605 move ledger.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Challenge-target continuity receipt.

**Failure and recovery:** No exact mapping leaves the challenge historically valid but not active against the new revision.

**Verification obligation:** Verify no challenge silently broadens to a parent argument or sibling node.

### AL606.20 — Reconcile response obligations against changed premises

**Purpose:** Determine whether a pending response still answers the same question after revision.

**Inputs:** Response obligation, target node, response schema, revision change categories.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Response-obligation continuity decision.

**Failure and recovery:** Unknown mapping cannot discharge or transfer an obligation.

**Verification obligation:** Test changed warrant, changed evidence pointer, changed conclusion and scope-only revision.

### AL606.21 — Handle late submissions bound to an old revision

**Purpose:** Preserve the original intended target of delayed messages arriving after a revision event.

**Inputs:** Late move, original session checkpoint, event ordering, revision event order, protocol policy.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Late-submission binding record.

**Failure and recovery:** Missing client state or uncertain ordering yields PENDING_BINDING, not automatic rebinding.

**Verification obligation:** Replay delayed, duplicated and reordered messages across a revision boundary.

### AL606.22 — Reconcile in-flight responses during revision

**Purpose:** Prevent race conditions when a response and a revision event occur concurrently.

**Inputs:** Response submission, revision event, server receipt times, causal tokens, pinned checkpoint.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Concurrent-event reconciliation receipt.

**Failure and recovery:** Clock uncertainty or missing causal predecessor leaves order UNKNOWN and affected transition pending.

**Verification obligation:** Test response-before-revision, revision-before-response, concurrent and clock-skew cases.

### AL606.23 — Propagate owner-issued corrections without local reinterpretation

**Purpose:** Apply canonical corrections only as references and declared mappings, not as locally invented content.

**Inputs:** AL-603 correction receipt, revised node lineage, impacted session refs.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Correction-propagation receipt.

**Failure and recovery:** Correction without owner receipt is a proposal, not an authoritative revision.

**Verification obligation:** Verify altered payload without owner signature/receipt is rejected.

### AL606.24 — Obtain participant acknowledgement where required

**Purpose:** Track acknowledgement of a changed target without interpreting it as agreement with the argument.

**Inputs:** Notice, participant identity, acknowledgement type, revised issue reference, protocol policy.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Participant acknowledgement ledger.

**Failure and recovery:** No delivery or no response remains UNKNOWN; silence cannot satisfy acknowledgement requirements.

**Verification obligation:** Verify read receipt is never converted to concession or acceptance.

### AL606.25 — Handle participant non-response and withdrawal

**Purpose:** Preserve voluntary participation and avoid inferring a position from absence after revision.

**Inputs:** Notice delivery, response deadline, withdrawal request, consent and role policy.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Non-response or withdrawal disposition.

**Failure and recovery:** Uncertain delivery or accessibility failure prevents adverse inference.

**Verification obligation:** Test non-response, unreachable participant, declined notice, explicit withdrawal and later re-entry.

### AL606.26 — Resolve divergent continuations from one historical session

**Purpose:** Allow multiple revision-specific discussion continuations without merging their meanings.

**Inputs:** Parent session checkpoint, target revisions, branch proposals, participant/access policies.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Revision continuation branch manifest.

**Failure and recovery:** Overlapping mutable obligations or incompatible scopes block automatic branching.

**Verification obligation:** Verify each branch can be reconstructed and no branch modifies its sibling.

### AL606.27 — Maintain lineage across repeated revisions

**Purpose:** Make chains V1→V2→V3 reconstructable without losing intermediate impact decisions.

**Inputs:** Ordered owner revision events, continuity receipts, session branches and mappings.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Revision continuity lineage graph reference.

**Failure and recovery:** Missing intermediate event prevents claiming complete lineage.

**Verification obligation:** Reconstruct a multi-revision chain and compare every edge to owner receipts.

### AL606.28 — Merge continuations only through canonical owner references

**Purpose:** Prevent a procedural merge from implying that argument content or participant positions are equivalent.

**Inputs:** Branch manifests, AL-603 revision identity, AL-605 merge policy, explicit participant position mappings.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Procedural merge request and receipt.

**Failure and recovery:** Different target revisions or unresolved commitment conflicts block merge.

**Verification obligation:** Verify no content nodes are merged or normalized by AL-606.

### AL606.29 — Enforce optimistic concurrency on owner revisions

**Purpose:** Prevent synchronization based on a stale read from overwriting or misbinding newer owner state.

**Inputs:** Pinned owner revision token, current revision token, conditional update/read contract.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Concurrency decision receipt.

**Failure and recovery:** Revision mismatch returns STALE_SOURCE and restarts impact analysis from the new revision.

**Verification obligation:** Race two revisions and verify no lost update or stale binding is accepted.

### AL606.30 — Detect revision loops and duplicate notifications

**Purpose:** Prevent repeated synchronization work from creating duplicate session events or recursive owner updates.

**Inputs:** Revision event IDs, idempotency keys, lineage graph, prior receipts.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Idempotency and cycle-detection report.

**Failure and recovery:** Ambiguous event identity is quarantined; no fuzzy deduplication may discard distinct revisions.

**Verification obligation:** Replay duplicate, cyclic and semantically similar but distinct revision events.

### AL606.31 — Recover interrupted synchronization

**Purpose:** Resume a partially completed revision-impact process without repeating side effects or losing acknowledgements.

**Inputs:** Continuity checkpoint, event ledger, pending notices, owner receipts, idempotency keys.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Recovery receipt and remaining-work list.

**Failure and recovery:** Corrupt checkpoint, changed owner revision or missing notice receipt requires reconciliation before resume.

**Verification obligation:** Interrupt after each side-effect boundary and verify exactly-once logical outcomes.

### AL606.32 — Preserve privacy and access restrictions across revisions

**Purpose:** Ensure new content and participant access are not inferred from prior revision permissions.

**Inputs:** Old/new classification, participant consent, session access policy, owner ACLs, redaction rules.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Revision access-decision record.

**Failure and recovery:** Unknown new classification blocks disclosure and export.

**Verification obligation:** Test permission downgrade, newly restricted premise, revoked consent and redacted continuation.

### AL606.33 — Handle removed, withdrawn or inaccessible canonical references

**Purpose:** Preserve a tombstone or owner status without reconstructing deleted content from memory.

**Inputs:** Owner deletion/withdrawal receipt, historical binding, retention/legal policy.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Reference tombstone and disposition.

**Failure and recovery:** No authoritative owner status leaves reference unresolved; do not infer deletion from 404 alone.

**Verification obligation:** Verify unavailable, deleted, access-denied and superseded are distinct.

### AL606.34 — Export a continuity package through AL-604

**Purpose:** Transport revision lineage, decisions and obligations without creating a competing interchange format.

**Inputs:** Continuity manifest, owner receipts, session references, access policy, AL-604 schema version.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** AL-604 continuity package and receipt.

**Failure and recovery:** Unsupported mandatory fields block complete export; no lossy conversion is labeled complete.

**Verification obligation:** Round-trip the package and compare all references and dispositions.

### AL606.35 — Produce a bounded continuity report

**Purpose:** Explain which session references remain valid, require re-confirmation, are superseded or remain unknown.

**Inputs:** Continuity case, revision pins, impact set, acknowledgements, obligation dispositions, export receipts.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Continuity report.

**Failure and recovery:** Missing owner receipt or unresolved mapping is surfaced as incomplete; no global session verdict is invented.

**Verification obligation:** Independent reviewer reconstructs the report from owner receipts and obtains the same classifications.

### AL606.36 — Close or suspend the continuity case

**Purpose:** Terminate synchronization only when all required reference decisions and notices are accounted for.

**Inputs:** Continuity report, pending obligations, participant acknowledgements, owner receipts, policy.

**Operations:**
1. Resolve exact canonical owner references and pin the source revisions before comparing any content or state.
2. Validate the triggering event, owner authority, policy version, idempotency key, access rights and continuity-case state.
3. Request authoritative lineage or revision metadata from the canonical owner; do not infer semantic equivalence from identifiers, text similarity or timestamps.
4. Record every mapping, impact decision and procedural disposition with its exact source/target revision, evidence references, rationale and causal predecessor.
5. Apply only the permitted synchronization action through the owning AL-603, AL-605 or AL-604 contract; never write into an owner's canonical object.
6. Emit an immutable receipt; retain unresolved references, failed notices, stale reads and incomplete owner responses as explicit gaps.

**Output:** Immutable continuity closure receipt.

**Failure and recovery:** Any mandatory unknown, undelivered notice or stale revision blocks CONTINUITY_COMPLETE.

**Verification obligation:** Verify closure class matches outstanding references and cannot imply argument acceptance or truth.

## 7. Downstream contracts

- AL-603 supplies authoritative revision events, changed-node declarations, node lineage and semantic revision receipts; AL-606 does not decide whether a revision is correct.
- AL-605 supplies authoritative session checkpoints, move references, obligations and participant actions; AL-606 does not rewrite a transcript or manufacture a new commitment.
- AL-604 transports the continuity package using its existing versioned interchange profile; AL-606 does not introduce a competing serialization.
- AL-600 receives only owner-approved dependency-impact references where its contract requires them; AL-606 does not revise the World Model or knowledge state.
- AL-435 receives no status change from a continuity decision. AL-479/520 receive no evidence-quality change. AL-521 receives a contradiction episode only through its own trigger contract.
- AL-068 may persist an approved continuity-history reference; AL-606 itself does not write Long-Term Memory.

## 8. Maturity and verification boundary

L1 documentary architecture only. The 36 procedures, 360 invariants, 36 read-only projections and 144 validation scenarios are design artifacts. All validation scenarios are NOT_STARTED. No runtime synchronizer, database, API, participant notification service, semantic-diff engine, revision authority or production integration is implemented or claimed. No GitHub Actions workflow is added or invoked.

## 9. Research limitations

W3C PROV provides a useful vocabulary for entities, activities, derivations, responsibility and provenance of provenance; PROV constraints describe validity conditions for provenance descriptions. These standards do not define IThink argument semantics, dialogue commitments or the correct policy for migrating participant positions. Those remain explicit IThink owner contracts. HTTP conditional requests can inform optimistic concurrency handling, but they do not substitute for canonical owner revision receipts or domain-level compatibility decisions.
