# AL-627 — Cross-Owner Epistemic Revision Publication and Recovery Invariants and Views

Documentary constraints over canonical owner operations. These invariants do not imply runtime enforcement or global atomicity.

## 1. Invariants

### transaction identity

- **INV-627-001:** One logical revision binds to one canonical AL-443 transaction.
- **INV-627-002:** A protocol anchor cannot mint a competing transaction ID.
- **INV-627-003:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-004:** Participant role and required/optional status are explicit.
- **INV-627-005:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-006:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-007:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-008:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-009:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-010:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### participant completeness

- **INV-627-011:** Every affected owner and required role is explicit.
- **INV-627-012:** Unknown required participant blocks preparation.
- **INV-627-013:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-014:** Participant role and required/optional status are explicit.
- **INV-627-015:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-016:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-017:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-018:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-019:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-020:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### authority and capability

- **INV-627-021:** Owner capabilities and approval are versioned and scoped.
- **INV-627-022:** No participant capability is inferred from another owner.
- **INV-627-023:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-024:** Participant role and required/optional status are explicit.
- **INV-627-025:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-026:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-027:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-028:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-029:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-030:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### frozen intent

- **INV-627-031:** Candidate digest and semantic delta remain immutable during preparation.
- **INV-627-032:** Any semantic edit invalidates prepare receipts.
- **INV-627-033:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-034:** Participant role and required/optional status are explicit.
- **INV-627-035:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-036:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-037:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-038:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-039:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-040:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### baseline vector

- **INV-627-041:** All owner reads and version tokens are explicit.
- **INV-627-042:** No unsupported global snapshot or serializability claim.
- **INV-627-043:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-044:** Participant role and required/optional status are explicit.
- **INV-627-045:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-046:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-047:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-048:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-049:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-050:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### atomicity selection

- **INV-627-051:** Protocol selection is bounded by the weakest required participant.
- **INV-627-052:** No global 2PC claim if one required owner cannot prepare.
- **INV-627-053:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-054:** Participant role and required/optional status are explicit.
- **INV-627-055:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-056:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-057:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-058:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-059:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-060:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### durable prepare

- **INV-627-061:** A prepare receipt means a durable owner-local promise.
- **INV-627-062:** Message receipt is not PREPARED.
- **INV-627-063:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-064:** Participant role and required/optional status are explicit.
- **INV-627-065:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-066:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-067:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-068:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-069:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-070:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### receipt validation

- **INV-627-071:** Prepare receipt binds exact owner, intent, baseline and expiry.
- **INV-627-072:** Ambiguous acknowledgement blocks commit.
- **INV-627-073:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-074:** Participant role and required/optional status are explicit.
- **INV-627-075:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-076:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-077:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-078:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-079:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-080:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### concurrency

- **INV-627-081:** Owner version changes are checked before decision and commit.
- **INV-627-082:** Stale baseline requires rebase or abort.
- **INV-627-083:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-084:** Participant role and required/optional status are explicit.
- **INV-627-085:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-086:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-087:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-088:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-089:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-090:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### decision

- **INV-627-091:** One immutable commit or abort decision follows all required evidence.
- **INV-627-092:** Timeout cannot decide transaction outcome.
- **INV-627-093:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-094:** Participant role and required/optional status are explicit.
- **INV-627-095:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-096:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-097:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-098:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-099:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-100:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### decision durability

- **INV-627-101:** Decision anchor persists before command dispatch.
- **INV-627-102:** No owner command while decision persistence is unknown.
- **INV-627-103:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-104:** Participant role and required/optional status are explicit.
- **INV-627-105:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-106:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-107:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-108:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-109:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-110:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### owner commit

- **INV-627-111:** Only owner-native receipt proves a local commit.
- **INV-627-112:** Command sent is not commit completed.
- **INV-627-113:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-114:** Participant role and required/optional status are explicit.
- **INV-627-115:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-116:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-117:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-118:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-119:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-120:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### owner abort

- **INV-627-121:** Every prepared owner confirms abort or explicit terminal disposition.
- **INV-627-122:** Abort does not erase revision history.
- **INV-627-123:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-124:** Participant role and required/optional status are explicit.
- **INV-627-125:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-126:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-127:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-128:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-129:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-130:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### partial publication

- **INV-627-131:** Mixed owner outcomes remain partial or in doubt.
- **INV-627-132:** No partial owner success is labelled globally committed.
- **INV-627-133:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-134:** Participant role and required/optional status are explicit.
- **INV-627-135:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-136:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-137:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-138:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-139:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-140:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### crash recovery

- **INV-627-141:** Recovery follows durable decision and exact receipts.
- **INV-627-142:** Crash cannot reverse a durable decision.
- **INV-627-143:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-144:** Participant role and required/optional status are explicit.
- **INV-627-145:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-146:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-147:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-148:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-149:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-150:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### idempotency

- **INV-627-151:** Retries use same stable command ID and intent digest.
- **INV-627-152:** Same key with different digest is rejected.
- **INV-627-153:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-154:** Participant role and required/optional status are explicit.
- **INV-627-155:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-156:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-157:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-158:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-159:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-160:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### ordering

- **INV-627-161:** Per-owner sequence and causal dependencies are checked.
- **INV-627-162:** No global total order is invented.
- **INV-627-163:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-164:** Participant role and required/optional status are explicit.
- **INV-627-165:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-166:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-167:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-168:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-169:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-170:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### notifications

- **INV-627-171:** Notification follows the committed owner revision.
- **INV-627-172:** Commit without notification is propagation pending.
- **INV-627-173:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-174:** Participant role and required/optional status are explicit.
- **INV-627-175:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-176:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-177:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-178:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-179:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-180:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### semantic acknowledgements

- **INV-627-181:** Recipient receipt and semantic application are distinct.
- **INV-627-182:** Transport receipt cannot close a dependency obligation.
- **INV-627-183:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-184:** Participant role and required/optional status are explicit.
- **INV-627-185:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-186:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-187:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-188:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-189:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-190:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### read visibility

- **INV-627-191:** Consumers see a complete prior/new view or explicit partial/blocked view.
- **INV-627-192:** Mixed owner versions cannot silently appear coherent.
- **INV-627-193:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-194:** Participant role and required/optional status are explicit.
- **INV-627-195:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-196:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-197:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-198:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-199:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-200:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### overlapping revisions

- **INV-627-201:** Conflicting transactions are detected and re-based through AL-443.
- **INV-627-202:** No silent last-write-wins semantic overwrite.
- **INV-627-203:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-204:** Participant role and required/optional status are explicit.
- **INV-627-205:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-206:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-207:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-208:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-209:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-210:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### compensation eligibility

- **INV-627-211:** Abortability, reversibility and append-only effects are classified.
- **INV-627-212:** Business rollback is not assumed for epistemic history.
- **INV-627-213:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-214:** Participant role and required/optional status are explicit.
- **INV-627-215:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-216:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-217:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-218:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-219:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-220:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### compensating revision

- **INV-627-221:** Correction after partial commit is a new authorized AL-443 event.
- **INV-627-222:** Historical owner commits are never deleted.
- **INV-627-223:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-224:** Participant role and required/optional status are explicit.
- **INV-627-225:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-226:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-227:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-228:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-229:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-230:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### contract drift

- **INV-627-231:** Participant API/schema/capability revisions are pinned.
- **INV-627-232:** Expired preparation cannot be reused after material contract change.
- **INV-627-233:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-234:** Participant role and required/optional status are explicit.
- **INV-627-235:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-236:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-237:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-238:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-239:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-240:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### evidence reconstruction

- **INV-627-241:** All receipts and version outcomes can be reconstructed from owner-native evidence.
- **INV-627-242:** No shadow event/evidence ledger is created.
- **INV-627-243:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-244:** Participant role and required/optional status are explicit.
- **INV-627-245:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-246:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-247:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-248:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-249:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-250:** No local assessment may write canonical data, issue authority or dispatch owner commands.

### publication closure

- **INV-627-251:** Closure requires all mandatory owner and visibility obligations.
- **INV-627-252:** AL-627 publication closure is not AL-443 semantic closure.
- **INV-627-253:** Every operation binds to exact transaction, candidate, policy and baseline revisions.
- **INV-627-254:** Participant role and required/optional status are explicit.
- **INV-627-255:** Unknown, expired, rejected, unavailable and ambiguous receipts remain distinct.
- **INV-627-256:** Owner-native evidence is required for every claimed local state transition.
- **INV-627-257:** The protocol status is bounded by the weakest required participant guarantee.
- **INV-627-258:** No timeout, retry, transport receipt or single owner response implies global completion.
- **INV-627-259:** All committed, aborted, partial and corrective events preserve immutable history.
- **INV-627-260:** No local assessment may write canonical data, issue authority or dispatch owner commands.


## 2. Read-only projections

- **VIEW-627-01 — Revision transaction anchor and intent digest:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-02 — Required participant manifest and roles:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-03 — Participant capability and atomicity matrix:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-04 — Frozen candidate and semantic delta:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-05 — Baseline owner version vector:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-06 — Protocol selection and guarantee profile:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-07 — Owner prepare receipt matrix:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-08 — Prepare completeness and expiry assessment:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-09 — Concurrent baseline and write-conflict reconciliation:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-10 — Durable commit/abort decision record:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-11 — Decision persistence and dispatch evidence:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-12 — Owner-local commit receipts:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-13 — Owner-local abort receipts:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-14 — Partial publication and in-doubt manifest:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-15 — Crash recovery checkpoint and decision replay:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-16 — Idempotency keys and duplicate delivery audit:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-17 — Per-owner ordering and sequence gaps:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-18 — Committed owner notification manifest:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-19 — Recipient semantic acknowledgement matrix:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-20 — Revision visibility envelope and read restrictions:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-21 — Overlapping revision conflict and rebase record:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-22 — Abortability and compensation eligibility:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-23 — Authorized compensating revision links:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-24 — Participant contract drift and reprepare status:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-25 — Revision publication evidence reconstruction:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.
- **VIEW-627-26 — Publication closure and outstanding obligations:** canonical AL-443 transaction reference, frozen intent digest, participant owner and role, baseline version, capability contract, prepare/decision/commit/abort receipts, notification and acknowledgement status, visibility restriction, compensation link, provenance and unresolved obligations. Read-only; no owner mutation or command dispatch.

## 3. Global invariants

- AL-443 remains the only semantic belief-revision owner and canonical revision transaction owner.
- AL-420 may sequence workflow execution but does not become a transaction authority or global commit coordinator.
- AL-413 retains durable knowledge governance and approval.
- Every owner performs only its own canonical local mutation through its own contract.
- Strict prepare/commit is permitted only when all required participants support durable prepare and decision recovery.
- Staged publication is explicitly non-atomic and may expose only a bounded prior, new, partial or blocked view.
- A durable COMMIT decision cannot be changed to ABORT; a durable ABORT decision cannot be changed to COMMIT.
- Lost responses are reconciled against owner-native state; they are not interpreted as failed commits.
- No exactly-once transport, global serializability, global clock or instantaneous visibility is assumed.
- A corrective epistemic revision is a new event; no prior evidence or historical state is erased.
- Publication closure is distinct from semantic revision closure and downstream reasoning recomputation.
- No transaction manager, lock service, outbox/inbox store, broker, event ledger or second World Model is created.
