# AL-AR04-641 — Atomic Candidate Memory Proposal Batch Commit

**Status:** implementation-backed specification; end-to-end execution evidence pending.  
**Version:** 1.0.0  
**Owner:** existing UnifiedMemoryGateway and MemoryRepository; no new memory subsystem.  
**Dependencies:** AL-AR04-640; MemoryRepository::transaction; MemoryTransactionContext; InternalResult.

## 1. Problem and boundary

An InternalResult can contain multiple candidate memory proposals. The previous gateway iterated over proposals and invoked repository mutators independently. Each individual mutator had its own savepoint, but there was no outer transaction covering the complete result batch. If proposal N passed validation and was stored, and proposal N+1 then failed validation or persistence, the earlier proposal could remain committed although the procedure's complete proposal batch had failed.

AL-641 makes one InternalResult memory-proposal list one SQLite transaction unit. It uses the existing MemoryRepository transaction owner and its restricted MemoryTransactionContext. It does not create another database, namespace, memory owner, promotion path or transaction manager.

## 2. Canonical ownership

- UnifiedMemoryGateway remains the only runtime path for procedure-proposed memory writes.
- MemoryRepository remains the SQLite transaction owner.
- MemoryTransactionContext remains a restricted local capability; it exposes no PDO, transaction controls, filesystem, network, process or adapter access.
- Every proposal remains a candidate requiring review.
- Existing records are never overwritten; equal content is UNCHANGED and differing content remains CONFLICTED.
- A business-level CONFLICTED result is reported in the batch summary and does not itself throw. An invalid proposal or persistence exception aborts the outer transaction.

## 3. Ordered batch algorithm

1. Receive one immutable InternalResult and actor.
2. If there are no proposals, return NO_PROPOSALS without opening a transaction.
3. If memory is unavailable, return NOT_PERSISTED_NO_MEMORY for each proposal without opening a transaction.
4. Open exactly one MemoryRepository::transaction for the proposal list.
5. For each proposal in original list order:
   - validate required identity and content fields;
   - require candidate lifecycle and review_required=true;
   - reject executable, active, verified or authorized claims;
   - derive or validate record ID;
   - read current record inside the transaction;
   - return UNCHANGED for identical content or CONFLICTED for differing existing content;
   - validate source and evidence descriptors;
   - write source, candidate record, source link and evidence through MemoryTransactionContext;
   - append the per-proposal outcome to the in-memory summary.
6. If all proposals finish, the repository releases nested savepoints and commits the one outer transaction.
7. If any validation or persistence operation throws, MemoryRepository rolls back the outer transaction, including all earlier candidate records, source descriptors, source links, evidence and events in the batch; the exception propagates.
8. Return the summary only after successful outer commit.

## 4. Transaction and failure semantics

| Condition | Required result |
|---|---|
| Empty proposal list | NO_PROPOSALS; no transaction. |
| Memory repository unavailable | NOT_PERSISTED_NO_MEMORY; no write attempt. |
| All valid new proposals | All candidate records and provenance commit together. |
| Existing record with identical canonical content | UNCHANGED; batch continues. |
| Existing record with different content | CONFLICTED; no overwrite; batch continues and other valid proposals may commit. |
| Later proposal invalid after earlier proposal writes | Throw; entire outer transaction rolls back. |
| Source/evidence/typed projection write fails | Throw; entire outer transaction rolls back. |
| SQLite commit fails | No successful summary is returned; repository transaction owner rolls back if still active. |

A conflict is a represented domain outcome, not a transaction exception. A validation or storage exception is a batch failure, not a partial-success summary.

## 5. Invariants

- **AL641-I01:** one InternalResult proposal list maps to one outer SQLite transaction.
- **AL641-I02:** proposals are processed in their original deterministic order.
- **AL641-I03:** all writes for one proposal batch use the same MemoryRepository transaction owner.
- **AL641-I04:** nested repository writes are savepoints under the one outer transaction.
- **AL641-I05:** any uncaught validation or persistence exception rolls back every earlier write in the batch.
- **AL641-I06:** source descriptors, candidate records, links, evidence, typed projections and memory events share the same transaction boundary.
- **AL641-I07:** identical existing content remains UNCHANGED.
- **AL641-I08:** differing existing content remains CONFLICTED and is never overwritten.
- **AL641-I09:** proposals remain candidates and require review.
- **AL641-I10:** transaction context exposes no unrestricted database handle or external side-effect capability.
- **AL641-I11:** the batch transaction does not include UnifiedWorkingState mutation; cross-store atomicity is not claimed.
- **AL641-I12:** no automatic retry, promotion, execution or external action is introduced.

## 6. Implementation mapping

| Requirement | Implementation |
|---|---|
| One outer transaction per InternalResult | UnifiedMemoryGateway::commitProposals |
| Restricted transactional operations | MemoryTransactionContext |
| Current record read | MemoryTransactionContext::getCurrentRecord |
| Source and evidence writes | MemoryTransactionContext::addSource / linkSource / addEvidence |
| Candidate record write | MemoryTransactionContext::storeRecord |
| Rollback on thrown error | MemoryRepository::transaction |
| Atomic failure and success fixtures | al641_atomic_memory_proposal_batch.php |

## 7. Explicit non-goals and remaining boundaries

AL-641 does not make WorkingState and SQLite one distributed transaction. The canonical procedure result is compare-and-appended to WorkingState before memory proposals are committed. If the SQLite batch fails, the WorkingState result remains present and the exception propagates; durable cross-store recovery requires a separate outbox/reconciliation contract. AL-641 also does not retry failed batches, compensate committed external effects, alter proposal identity, resolve semantic conflicts, or promote candidates to verified knowledge.

## 8. Validation status

The new test covers rollback after a later invalid proposal, rollback of earlier source provenance, absence of partial record rows, and successful two-proposal commit. It is registered in the standalone PHP test runner. Status remains NOT_STARTED until executed against the repository's SQLite schema and PHP runtime. GitHub Actions are not used.
