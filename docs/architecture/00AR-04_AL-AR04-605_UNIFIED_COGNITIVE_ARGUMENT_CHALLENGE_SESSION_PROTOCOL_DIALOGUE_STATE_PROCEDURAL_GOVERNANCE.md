# AL-AR04-605 — Unified Cognitive Argument Challenge Session Protocol, Dialogue State and Procedural Governance

**Family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-604, stacked on Draft PR #371.  
**Status:** L1 documentary architecture specification; runtime implementation and empirical execution are not claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model. Internal skills and workers are coordinated operations of the same identity, not independent minds. External participants remain external identities.

## 1. Purpose

AL-605 specifies the procedural protocol by which the unified IThink cognitive system initiates, conducts, pauses, resumes, branches, moderates, closes and exports a bounded argument-challenge session involving one or more external participants or systems. It governs dialogue state and procedural moves—not the truth of claims, validity of proofs, quality of evidence, admissibility of arguments, or correctness of decisions.

The protocol provides explicit commencement conditions, participant and role registration, session purpose, scope binding, permitted move vocabulary, turn order, response obligations, concessions, retractions, clarification, appeals, time windows, interruption recovery, multi-party queues, branch lineage, privacy, accessibility, conduct safeguards, closure classes, dissent preservation and auditable handoff.

## 2. Strict ownership boundaries

- **AL-603** owns argument cases, premises, warrants, backing, qualifiers, assumptions, argumentation schemes, critical questions, defeaters, burden contracts, argument comparison and argument revision.
- **AL-604** owns semantic-preserving interchange of reasoning artifacts between canonical owners and consumers.
- **AL-224** owns learner-facing reasoning education and human argument-evaluation workflows.
- **AL-442** owns inference-step semantics, proof/argument graphs, derivations and counterargument analysis.
- **AL-068** owns durable disagreement and argument-memory history.
- **AL-569** owns multi-stage reasoning and deliberation scheduling.
- **AL-521** owns contradiction episodes; **AL-600** owns knowledge revision and dependency impact.
- **AL-435** owns epistemic claim identity and status; **AL-479/520** own evidence appraisal and synthesis.
- **AL-575/586** retain action authorization and governed execution.

AL-605 does not create an argument evaluator, argument graph, evidence store, proof checker, truth-maintenance system, dispute-resolution oracle, confidence score, consensus engine, persistent memory, or action authority. Session state is a procedural event ledger with references to canonical owner artifacts, not a second knowledge representation.

## 3. Non-negotiable semantics

1. A dialogue move is not a proposition's truth value.
2. A participant's commitment is a recorded conversational position, not a claim about their private belief.
3. A challenge is not a rebuttal verdict; it opens a response obligation.
4. A concession is scoped to its exact proposition, conditions, context and speaker.
5. A retraction appends a state change; it never erases history.
6. Silence, timeout, withdrawal, absence, refusal and inability to respond are distinct.
7. Procedural closure is not consensus, proof, acceptance, truth or authorization.
8. Internal workers do not become independent participants or independent witnesses.
9. Session roles do not confer subject-matter competence or epistemic authority.
10. Translation, summarization and transcript projections never replace canonical moves.
11. Branching and merging concern dialogue event histories only; they do not merge canonical argument graphs.
12. Unresolved issues, minority positions and unanswered obligations remain visible.

## 4. Session lifecycle

The state machine includes DRAFT, WAITING_FOR_PARTICIPANTS, READY, OPENING, ACTIVE, WAITING_FOR_RESPONSE, PAUSED, SUSPENDED, APPEAL_PENDING, BRANCHED, CLOSING, CLOSED_PROCEDURAL, CLOSED_UNRESOLVED, WITHDRAWN, EXPIRED, CANCELLED and REFUSED. State transitions require an authorized event, exact prior state, protocol version and audit receipt. No generic PASS or ACCEPTED state exists.

## 5. Normative data contracts

- **SessionHeader:** session_id, parent_task_ref, argument_case_ref, purpose_contract_ref, protocol_profile_id/version, creation_event, initiator_ref, privacy_class, state and revision.
- **ParticipantRecord:** external_identity_ref, assurance_level, consent_state, declared_attributes, language/accessibility preferences and retention constraints.
- **RoleAssignment:** participant_ref, session-local role, permitted move set, effective interval, assigning authority and conflict/recusal status.
- **MoveRecord:** move_id, speaker_ref, move_type, target_ref, original_content_ref, scope_ref, timestamp/order token, protocol version, required fields, provenance and validation result.
- **CommitmentEvent:** participant_ref, proposition_ref, exact scope, conditions, modality, source_move_ref and active/retracted/suspended state.
- **ResponseObligation:** originating_move_ref, obligated_role/participant, allowed response classes, due policy, extensions, status and closure reason.
- **ProceduralRuling:** rule_ref/version, target event, ruling, rationale, reviewer, appeal status and supersession link.
- **BranchManifest:** parent session/checkpoint, branch scope, inherited protocol version, local event range and unresolved shared obligations.
- **ClosureReceipt:** outcome class, completed obligations, unanswered challenges, dissent references, appeals, access/redaction accounting, export references and explicit non-claims.

These records are session-local and append-oriented. Canonical argument/evidence/claim objects remain with their owners.

## 6. Forty-six procedures

### AL605.01 — Establish challenge-session identity

**Purpose:** Create a stable session identity linked to one argument case and one parent task without creating a second argument graph.

**Inputs:** Argument-case reference, parent task, initiating authority, idempotency key, requested protocol profile.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Immutable session header and creation receipt.

**Failure and recovery:** Unknown case, stale revision, duplicate key with different payload, or unauthorized initiator blocks creation without mutating the case.

**Verification obligation:** Replay the same request and verify one session identity and an auditable duplicate response.

### AL605.02 — Declare session purpose and permitted outcome

**Purpose:** State whether the exchange seeks clarification, criticism, review, inquiry, or procedural resolution; do not treat participation as a demand for consensus.

**Inputs:** Session identity, requester purpose, target issue references, permitted outcome classes, prohibited uses.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Purpose-bound session contract.

**Failure and recovery:** Ambiguous or coercive purpose, hidden decision use, or missing target scope requires clarification or refusal.

**Verification obligation:** Verify every permitted move and closure status is compatible with the declared purpose.

### AL605.03 — Register participants and external identities

**Purpose:** Represent external people and systems accurately while preserving the rule that internal skills and workers belong to one Cognitive Identity.

**Inputs:** Participant identifiers, organization/role claims, authentication evidence, participation mode, consent status.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Participant registry with identity assurance labels.

**Failure and recovery:** Identity ambiguity, impersonation signal, duplicate identity conflict, or absent consent prevents privileged participation.

**Verification obligation:** Test identity collision, pseudonymous participation, and internal worker fan-out without multiplying Cognitive Identity.

### AL605.04 — Assign procedural roles and role boundaries

**Purpose:** Assign roles such as initiator, standpoint holder, challenger, respondent, facilitator, observer, and recorder as session-local functions.

**Inputs:** Participant registry, purpose contract, conflict declarations, role permissions.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Versioned role map and permission matrix.

**Failure and recovery:** Self-assignment to privileged role, incompatible role combination, or undisclosed conflict blocks the move.

**Verification obligation:** Verify least privilege and role changes are traceable and reversible.

### AL605.05 — Bind the disputed issue without copying its argument graph

**Purpose:** Select exact claim and argument references from AL-603; keep content ownership and semantic meaning at the canonical owner.

**Inputs:** Argument-case ID, claim IDs, relevant argument node IDs, scope and revision pins.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Issue binding manifest.

**Failure and recovery:** Missing, ambiguous, stale, or unauthorized reference suspends issue binding.

**Verification obligation:** Compare references before and after the session; canonical graph must remain unchanged.

### AL605.06 — Select a dialogue protocol profile

**Purpose:** Choose a typed protocol appropriate to inquiry, critical discussion, review, or clarification without assuming every exchange is adversarial.

**Inputs:** Purpose contract, participant count, synchronous/asynchronous mode, applicable institutional rules.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Protocol profile and rule-set version.

**Failure and recovery:** No compatible profile, conflicting mandatory rules, or invalid jurisdictional assumptions blocks commencement.

**Verification obligation:** Replay a fixed move trace under the pinned profile and verify deterministic admissibility.

### AL605.07 — Check commencement preconditions

**Purpose:** Ensure the session can start safely and meaningfully before accepting substantive moves.

**Inputs:** Purpose contract, participant consent, role map, issue binding, access policy, profile, resource limits.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Commencement decision with unmet-condition list.

**Failure and recovery:** Any mandatory precondition absent results in WAITING, REFUSED, or CANCELLED—not an implicit start.

**Verification obligation:** Test each precondition independently and verify no substantive move is accepted before commencement.

### AL605.08 — Establish shared procedural starting points

**Purpose:** Record agreed process rules, definitions of move types, time limits and scope; do not manufacture agreement on factual premises.

**Inputs:** Protocol profile, proposed procedural rules, participant acknowledgements, institutional constraints.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Opening agreement record.

**Failure and recovery:** Disagreement about mandatory procedure prevents normal commencement or routes to a declared alternative profile.

**Verification obligation:** Verify a participant's acknowledgement cannot be interpreted as acceptance of the disputed claim.

### AL605.09 — Create agenda and issue sequence

**Purpose:** Order topics and subissues to prevent silent scope expansion while allowing justified additions through controlled amendment.

**Inputs:** Bound issue references, participant proposals, priority constraints, time/resource budgets.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Versioned agenda with dependencies and budget.

**Failure and recovery:** Unbounded agenda, hidden item, or resource overrun triggers deferral or rescoping.

**Verification obligation:** Replay agenda amendments and confirm earlier turn references retain their original target.

### AL605.10 — Control turn ownership and sequencing

**Purpose:** Ensure every move has an authorized speaker and legal position in the session state machine.

**Inputs:** Current state, participant role, turn token, prior move, protocol profile.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Ordered move ledger.

**Failure and recovery:** Out-of-turn, replayed, duplicated, or stale-token moves are rejected or retained as non-operative submissions.

**Verification obligation:** Verify concurrency races yield one accepted sequence and deterministic conflict receipts.

### AL605.11 — Validate speech-act type and move syntax

**Purpose:** Classify procedural moves such as assert, challenge, question, answer, concede, retract, clarify, defer, appeal, pause and withdraw.

**Inputs:** Submitted move, protocol vocabulary, speaker permissions, target reference.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Typed move record or structured rejection.

**Failure and recovery:** Unrecognized, malformed, or semantically overloaded move remains unprocessed and cannot alter commitments.

**Verification obligation:** Test valid, malformed, unknown-extension and adversarially mislabeled moves.

### AL605.12 — Bind each challenge to an exact target

**Purpose:** Prevent vague challenges from being treated as attacks on an entire argument when only one premise or step is questioned.

**Inputs:** Challenge move, target claim/premise/warrant/step reference, source revision, challenge category.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Target-bound challenge record.

**Failure and recovery:** Missing target, ambiguous target, or unsupported cross-revision pointer routes to clarification.

**Verification obligation:** Verify challenges never silently broaden from a node to an entire case.

### AL605.13 — Create response obligations and due conditions

**Purpose:** Track what response is procedurally owed, by whom and by when without deciding whether the response is substantively adequate.

**Inputs:** Accepted challenge, role map, protocol profile, due policy, accessibility/time constraints.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Response obligation ledger entry.

**Failure and recovery:** No authorized respondent, impossible deadline, or conflicting obligation triggers reassignment request or suspension.

**Verification obligation:** Test multiple obligations, extension, expiry and cancellation without fabricating a substantive answer.

### AL605.14 — Request clarification without converting it into rebuttal

**Purpose:** Provide a safe path for resolving ambiguity in terms, scope, references or move intent.

**Inputs:** Ambiguous move or issue, requested clarification fields, participant language preference.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Clarification exchange linked to original move.

**Failure and recovery:** Non-response, repeated ambiguity or clarification that changes issue identity triggers suspension or amendment.

**Verification obligation:** Verify clarification never becomes an implicit concession or attack.

### AL605.15 — Request supporting material by canonical reference

**Purpose:** Allow participants to request the source or artifact behind a statement without creating another evidence appraisal system.

**Inputs:** Move reference, requested evidence class, canonical owner pointer, access rights.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Evidence-request event and owner receipt reference.

**Failure and recovery:** Unavailable or restricted material remains unavailable; no fabricated placeholder or automatic negative inference.

**Verification obligation:** Verify the session records request status without changing evidence quality or epistemic status.

### AL605.16 — Record concessions as scoped procedural commitments

**Purpose:** Represent explicit concessions without treating them as universal truth or extending them beyond the agreed scope.

**Inputs:** Concession move, exact proposition reference, participant identity, scope, conditions.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Scoped concession event.

**Failure and recovery:** Ambiguous, coerced, conditional-but-unqualified, or out-of-scope concession is rejected or clarified.

**Verification obligation:** Test that a concession to a subclaim does not imply acceptance of the parent conclusion.

### AL605.17 — Process retraction and correction transparently

**Purpose:** Permit participants to correct or withdraw commitments with a visible history and declared consequences.

**Inputs:** Retraction move, prior commitment ID, speaker, reason category, profile rules.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Retraction event and affected-obligation list.

**Failure and recovery:** Attempted retraction of another participant's commitment or deletion of history is rejected.

**Verification obligation:** Verify retraction changes current dialogue state but never erases historical moves.

### AL605.18 — Represent qualified, provisional and suspended positions

**Purpose:** Prevent binary agree/disagree framing when a participant's position is conditional, tentative or awaiting information.

**Inputs:** Position statement, qualification, scope, condition, expiry/review trigger.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Qualified-position event.

**Failure and recovery:** Lossy binary normalization or omitted conditions blocks state update.

**Verification obligation:** Test preservation of qualifiers through export, replay and summaries.

### AL605.19 — Handle scope challenges and boundary disputes

**Purpose:** Resolve procedural questions about whether a move falls inside the declared issue without deciding the substantive claim.

**Inputs:** Move target, session scope, proposed boundary interpretation, source contract.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Scope ruling or unresolved boundary record.

**Failure and recovery:** Scope conflict, unauthorized expansion, or hidden narrowing suspends affected item.

**Verification obligation:** Verify no agenda or issue boundary changes without versioned consent and audit.

### AL605.20 — Route burden-of-justification references

**Purpose:** Expose the burden allocation already defined by AL-603 or an applicable external rule; do not invent a burden rule.

**Inputs:** ArgumentCase burden contract, protocol profile, participant roles, challenge target.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Burden-routing receipt.

**Failure and recovery:** Missing or conflicting burden contract is escalated to AL-603 owner/human review; no default burden is invented.

**Verification obligation:** Test that turn-taking and silence cannot be treated as burden discharge unless the contract explicitly says so.

### AL605.21 — Raise and resolve procedural objections

**Purpose:** Provide a controlled path to challenge rule application, role assignment, timing, access or moderation.

**Inputs:** Objection move, target procedure, rule version, supporting record references.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Procedural objection episode.

**Failure and recovery:** Objection to substantive truth disguised as procedure is reclassified or routed to AL-603 without erasure.

**Verification obligation:** Verify objections do not rewrite prior move history or alter canonical claim status.

### AL605.22 — Maintain relevance and prevent topic drift

**Purpose:** Keep the session aligned with its purpose while allowing related issues to be added transparently.

**Inputs:** Current agenda item, submitted move, semantic links, participant request.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Relevance routing event.

**Failure and recovery:** Repeated unrelated moves may be rate-limited or deferred under the profile; no viewpoint is suppressed solely for disagreement.

**Verification obligation:** Test legitimate new issue, distraction, and false-positive relevance classifications with appeal.

### AL605.23 — Deduplicate repeated challenges without suppressing independent grounds

**Purpose:** Avoid counting repeated submissions as new objections while preserving materially distinct reasons and independent participants.

**Inputs:** Challenge records, canonical target, reason reference, participant and time metadata.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Challenge-family linkage.

**Failure and recovery:** Uncertain similarity remains separate pending review; identical text does not prove identical reasoning or independence.

**Verification obligation:** Verify deduplication never reduces source provenance or participant accountability.

### AL605.24 — Support asynchronous participation windows

**Purpose:** Allow delayed exchanges with explicit ordering, deadlines and version pins.

**Inputs:** Protocol profile, participant time windows, turn queue, notification policy.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Asynchronous turn schedule and receipt ledger.

**Failure and recovery:** Stale replies, clock uncertainty, missed notifications or changed issue revisions suspend automatic sequencing.

**Verification obligation:** Replay delayed and reordered messages with stable event ordering.

### AL605.25 — Apply timeout, pause and waiting states

**Purpose:** Distinguish participant silence, technical delay, deliberate pause and unavailable evidence.

**Inputs:** Outstanding obligations, deadline policy, pause request, clock source, interruption evidence.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Timed state transition with rationale.

**Failure and recovery:** Clock drift, missing deadline policy or disputed notice prevents adverse inference.

**Verification obligation:** Test deadline boundary, pause/resume and notification failure.

### AL605.26 — Interrupt and resume a session safely

**Purpose:** Preserve the exact state across network failure, process restart or explicit pause.

**Inputs:** Session event ledger, checkpoint, outstanding obligations, profile version, resume authority.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Resume receipt and state-difference report.

**Failure and recovery:** Corrupt checkpoint, divergent event history or incompatible profile blocks resume and requires recovery review.

**Verification obligation:** Compare pre-interruption and post-resume state for exact event and obligation continuity.

### AL605.27 — Allow participant withdrawal and departure

**Purpose:** Support voluntary exit without treating departure as agreement, defeat or misconduct.

**Inputs:** Withdrawal request, participant commitments, outstanding obligations, retention policy.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Withdrawal event and viability assessment.

**Failure and recovery:** Coercion, disputed identity or retention conflict is escalated; withdrawal never becomes concession.

**Verification obligation:** Test withdrawal at each protocol stage and verify no truth-status change.

### AL605.28 — Admit a late participant under controlled conditions

**Purpose:** Allow new participants without silently exposing earlier private material or rewriting past dialogue.

**Inputs:** Join request, identity assurance, role proposal, access scope, session checkpoint.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Join receipt and access snapshot.

**Failure and recovery:** Missing consent, conflict or insufficient access rights limits or rejects admission.

**Verification obligation:** Verify late joiner cannot edit prior commitments or receive unauthorized content.

### AL605.29 — Facilitate without deciding substantive truth

**Purpose:** Define a facilitator's procedural authority and keep it separate from epistemic or proof authority.

**Inputs:** Role map, procedural profile, objection queue, facilitator credentials.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Facilitation event log.

**Failure and recovery:** Facilitator conflict or scope overreach triggers recusal/appeal and preserves disputed action.

**Verification obligation:** Test facilitator cannot set truth, proof, acceptance or action status.

### AL605.30 — Provide neutral moderation and appeal

**Purpose:** Allow review of procedural rulings with independent authority where required by the session contract.

**Inputs:** Ruling, appeal move, reviewer assignment policy, conflict disclosures.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Appeal record and final procedural disposition.

**Failure and recovery:** No eligible reviewer or unresolved conflict leaves appeal pending; no automatic affirmation.

**Verification obligation:** Verify appeals are versioned, reviewable and do not rewrite original ruling.

### AL605.31 — Coordinate multi-party turn queues

**Purpose:** Manage more than two participants without assuming a binary protagonist/antagonist structure.

**Inputs:** Participant roles, agenda, move dependencies, priority and fairness policy.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Multi-party queue state.

**Failure and recovery:** Priority conflicts or resource saturation cause deterministic deferral, not silent dropping.

**Verification obligation:** Test fairness, reordering and participant count changes.

### AL605.32 — Create parallel dialogue branches for distinct subissues

**Purpose:** Permit exploration of separate procedural paths while retaining a common parent session and issue identity.

**Inputs:** Parent session, subissue references, branch proposal, access and resource policy.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Branch manifest and lineage.

**Failure and recovery:** Overlapping scope or shared mutable state blocks branch creation or requires explicit partition.

**Verification obligation:** Verify no branch silently modifies parent or sibling dialogue state.

### AL605.33 — Preserve branch lineage and cross-references

**Purpose:** Make it possible to reconstruct where every branch came from and what changed.

**Inputs:** Branch manifest, parent checkpoint, move references, revision events.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Branch lineage record.

**Failure and recovery:** Missing parent checkpoint or incompatible revisions mark lineage incomplete.

**Verification obligation:** Test lineage reconstruction after branch export and replay.

### AL605.34 — Merge dialogue branches only as a procedural operation

**Purpose:** Combine compatible session records without merging argument graphs or erasing dissent.

**Inputs:** Branch records, merge proposal, participant permissions, conflict list.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Merged session timeline with unresolved conflict list.

**Failure and recovery:** Conflicting commitments or incompatible protocol versions prevent automatic merge.

**Verification obligation:** Verify all source branch histories remain independently retrievable.

### AL605.35 — Declare conflicts of interest and recusal

**Purpose:** Expose relevant conflicts that affect procedural role eligibility without speculating about motives.

**Inputs:** Participant disclosures, organizational relations, role policy, recusal request.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Conflict declaration and role-eligibility decision.

**Failure and recovery:** Undisclosed suspected conflict remains an uncertainty, not a finding; escalation follows policy.

**Verification obligation:** Test declared, disputed, incomplete and withdrawn disclosures.

### AL605.36 — Support language, accessibility and communication accommodations

**Purpose:** Make procedural participation accessible without altering semantic content or treating translation as authoritative evidence.

**Inputs:** Language preferences, accessibility needs, source-language move, translation policy, accommodation consent.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Accommodation record and linked language projections.

**Failure and recovery:** Unreliable translation or inaccessible format pauses affected move rather than guessing meaning.

**Verification obligation:** Test semantic preservation across language, screen-reader and delayed communication paths.

### AL605.37 — Enforce privacy, confidentiality and least disclosure

**Purpose:** Protect participant data and restricted evidence while maintaining required auditability.

**Inputs:** Access policy, data classification, consent, retention schedule, participant permissions.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Access decision log and permitted transcript projection.

**Failure and recovery:** Unauthorized disclosure or policy conflict suspends affected export and triggers incident procedure.

**Verification obligation:** Test least privilege, revocation, redaction and audit without exposing restricted payload.

### AL605.38 — Handle hostile, coercive and manipulative conduct procedurally

**Purpose:** Protect voluntary participation and session integrity without diagnosing participants or suppressing legitimate criticism.

**Inputs:** Reported conduct, move history, conduct policy, participant safety request, moderation authority.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Conduct incident and proportionate procedural action.

**Failure and recovery:** Unverified allegation remains allegation; automated inference of intent or character is prohibited.

**Verification obligation:** Test abuse reports, false reports, legitimate forceful criticism and appeals.

### AL605.39 — Close a session with explicit outcome classes

**Purpose:** Record what happened procedurally without converting closure into truth or consensus.

**Inputs:** Session state, outstanding obligations, participant positions, closure request, profile.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Closure receipt with outcome class and open obligations.

**Failure and recovery:** Open mandatory response or appeal blocks resolved-procedural closure; closure never asserts claim truth.

**Verification obligation:** Verify each outcome class maps only to permitted downstream effects.

### AL605.40 — Preserve unresolved issues and dissent

**Purpose:** Ensure unresolved positions, minority views and unanswered challenges survive closure and handoff.

**Inputs:** Move ledger, position records, unanswered obligations, dissent statements, closure contract.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Unresolved-issue and dissent register.

**Failure and recovery:** Missing participant statement remains unknown, not dissent or consent; unavailable data is labeled.

**Verification obligation:** Test transcript compression and export for loss of minority or unresolved positions.

### AL605.41 — Export a protocol transcript through AL-604

**Purpose:** Hand off the session record as a typed, versioned artifact without creating a second argument or memory store.

**Inputs:** Session event ledger, closure receipt, privacy policy, AL-604 interchange profile.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** AL-604-compatible session artifact and receipt.

**Failure and recovery:** Unsupported mandatory field blocks typed export; no lossy conversion is labeled complete.

**Verification obligation:** Round-trip the protocol fixture and compare every required field and reference.

### AL605.42 — Replay a session under its original protocol version

**Purpose:** Enable deterministic reconstruction of the procedural history without re-running participants or rewriting their intent.

**Inputs:** Immutable move ledger, profile version, clock/order metadata, role history, checkpoint.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Replay report and state digest.

**Failure and recovery:** Missing event, changed rules or unavailable external state yields partial replay with explicit gap.

**Verification obligation:** Compare replay state against stored closure receipt and document any divergence.

### AL605.43 — Version protocol rules and migrate sessions safely

**Purpose:** Prevent silent changes in allowed moves or participant rights when protocol definitions evolve.

**Inputs:** Current profile, target profile, open sessions, migration policy, compatibility matrix.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Protocol version and migration receipt.

**Failure and recovery:** Non-equivalent rule change blocks migration or requires session restart under new profile.

**Verification obligation:** Test backward replay and migration with removed, added and changed move types.

### AL605.44 — Protect session resources and prevent procedural denial of service

**Purpose:** Keep the exchange within declared computational, storage and human-attention limits without ranking arguments.

**Inputs:** Rate policy, queue depth, payload size, branch count, retention budget, resource telemetry.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Resource-control events and budget report.

**Failure and recovery:** Quota exhaustion cannot silently delete evidence or dissent; critical access paths remain auditable.

**Verification obligation:** Test saturation, replay storms, oversized payloads and recovery.

### AL605.45 — Enforce non-escalation into truth, proof or action authority

**Purpose:** Guarantee dialogue outcomes cannot be consumed as proof verdicts, belief promotion, risk acceptance or execution permission.

**Inputs:** Session outcome, downstream consumer request, canonical authority map, policy versions.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Non-escalation receipt and typed downstream references.

**Failure and recovery:** Any consumer requests stronger semantics than the session owns; block and report incompatible use.

**Verification obligation:** Test attempted coercion of procedural closure into PASS, truth, consensus or authorization.

### AL605.46 — Audit completeness and close the session record

**Purpose:** Verify that the procedural history is internally complete and that every exception is visible before final archival handoff.

**Inputs:** Move ledger, obligation ledger, appeals, branch lineage, access log, closure receipt, export receipt.

**Operations:**
1. Resolve and pin every canonical reference and the active protocol version.
2. Validate authority, role, consent, state and required fields before accepting the event.
3. Append the event with its original content reference, scope, provenance and causal predecessor.
4. Update only the session-local procedural state; route semantic changes to the canonical owner.
5. Emit a typed receipt and notify only participants authorized by the access policy.
6. Preserve rejected, deferred, ambiguous and interrupted submissions as auditable non-operative records where policy permits.

**Output:** Session completeness report and final immutable receipt.

**Failure and recovery:** Missing event, unresolved appeal or unaccounted redaction prevents complete status.

**Verification obligation:** Perform independent reconstruction from exported artifacts and verify all gaps are enumerated.

## 7. Downstream contracts

- AL-603 receives exact challenge, concession, retraction, qualification and unanswered-obligation references; it decides argument semantics.
- AL-604 transports session records and canonical references without semantic loss.
- AL-068 may persist an approved session-history reference under its own retention and memory-governance rules; AL-605 does not write long-term memory directly.
- AL-521 receives genuine contradiction episodes only when its trigger contract is met; ordinary disagreement is not automatically a contradiction event.
- AL-435 receives no epistemic status change from a session outcome.
- AL-575/586 receive no authorization from participant agreement or procedural closure.

## 8. Verification and maturity

L1 documentary maturity only. The 46 procedures, 460 invariants, 46 read-only projections and 184 validation scenarios are design artifacts. All scenarios are NOT_STARTED. No runtime dialogue engine, participant identity service, notification system, database schema, API, moderation classifier, consensus engine, action authorization or empirical user study is implemented or claimed. No GitHub Actions workflow is added or invoked.
