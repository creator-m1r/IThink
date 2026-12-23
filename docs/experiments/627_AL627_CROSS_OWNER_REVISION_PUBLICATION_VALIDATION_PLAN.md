# AL-627 — Cross-Owner Epistemic Revision Publication and Recovery Validation Plan

**Maturity:** L1 documentary design. All scenarios are **NOT_STARTED**. Use synthetic owner records, simulated version vectors, mock durable receipts, failure injection in a model fixture and read-only reconciliation. No real database, broker, message, external service, production knowledge store or runtime transaction is invoked.

## Validation rules

- Every fixture binds one AL-443 transaction, frozen candidate digest, policy, baseline vector and participant manifest.
- Each owner is simulated as an independent authority with its own local transaction capabilities.
- Distinguish strict 2PC from staged non-atomic publication; the protocol may not claim stronger semantics than the weakest required participant.
- Inject failures before and after every prepare, decision, commit, notification and acknowledgement boundary.
- Model crash/restart, lost response, duplicate delivery, reordering, concurrent writes, expired prepare, contract drift and partial availability.
- Preserve owner-local commit and abort receipts, immutable decision, visibility envelope and all historical evidence.
- Test recovery only from durable decision and owner-native state; never infer outcome from elapsed time.
- Test append-only compensation as a new authorized revision, never as history erasure.
- Verify that consumers cannot silently mix owner versions.
- All scenarios remain NOT_STARTED until executed and independently recorded.

## Scenario matrix

### Group A — identity and participant (EXP-627-001–EXP-627-008)

#### EXP-627-001 — duplicate logical transaction identity

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-002 — same transaction ID with a different semantic revision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-003 — required owner omitted from impact manifest

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-004 — optional observer incorrectly blocks commit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-005 — participant owner reference changes after freeze

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-006 — participant role misclassified as writer

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-007 — dependency closure is bounded but marked complete

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-008 — participant set changes after candidate freeze

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group B — authority and capability (EXP-627-009–EXP-627-016)

#### EXP-627-009 — missing AL-413 approval

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-010 — owner lacks durable prepare but strict 2PC selected

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-011 — capability contract version changed

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-012 — delegated authority expires before decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-013 — authority applies to wrong scope

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-014 — owner supports local atomicity but not durable prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-015 — participant refuses unsupported abort promise

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-016 — owner API capability is inferred rather than declared

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group C — intent and baseline (EXP-627-017–EXP-627-024)

#### EXP-627-017 — candidate digest changes after prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-018 — one owner baseline advances before prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-019 — version vector has missing owner token

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-020 — owner snapshot skew is misrepresented as global snapshot

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-021 — candidate changes only in metadata but digest mismatch

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-022 — baseline token refers to stale owner revision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-023 — read snapshot excludes a dependent canonical owner

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-024 — policy revision changes after intent freeze

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group D — prepare and receipts (EXP-627-025–EXP-627-032)

#### EXP-627-025 — message received but no durable prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-026 — prepare receipt has wrong intent digest

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-027 — prepare receipt expires before decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-028 — participant prepared but lost response

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-029 — receipt does not bind owner identity

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-030 — prepare receipt omits abort contract

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-031 — prepare status ambiguous between staged and durable

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-032 — duplicate prepare request returns inconsistent receipt

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group E — concurrency and decision (EXP-627-033–EXP-627-040)

#### EXP-627-033 — write conflict after prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-034 — commit decision attempted with missing mandatory prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-035 — timeout incorrectly interpreted as abort

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-036 — decision record persistence result unknown

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-037 — participant baseline changes after all prepare receipts

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-038 — two revision intents race on same subject

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-039 — policy authorization revoked before decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-040 — participant contract changes between prepare and decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group F — commit and abort (EXP-627-041–EXP-627-048)

#### EXP-627-041 — commit command sent but receipt lost after actual commit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-042 — participant rejects durable commit decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-043 — abort receipt missing for one prepared owner

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-044 — contradictory commit and abort commands dispatched

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-045 — commit response arrives after coordinator restart

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-046 — owner reports success but version did not advance

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-047 — abort succeeds at one owner and remains unknown at another

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-048 — same commit command applied twice

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group G — partial publication and recovery (EXP-627-049–EXP-627-056)

#### EXP-627-049 — one owner commits while another unavailable

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-050 — coordinator crash before decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-051 — coordinator crash after durable commit decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-052 — recovery attempts to change COMMIT to ABORT

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-053 — owner commits but its receipt is corrupted

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-054 — recovery checkpoint omits one participant

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-055 — participant is restored from backup to older version

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-056 — partial commit is mislabeled as complete

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group H — idempotency and ordering (EXP-627-057–EXP-627-064)

#### EXP-627-057 — same command delivered twice

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-058 — same idempotency key reused with different digest

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-059 — notifications arrive out of owner order

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-060 — two revisions overlap on same canonical subject

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-061 — duplicate event arrives after recipient restart

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-062 — owner sequence has a gap

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-063 — older notification arrives after newer owner revision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-064 — retry uses a new identity for same logical operation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group I — notification and acknowledgement (EXP-627-065–EXP-627-072)

#### EXP-627-065 — owner commit succeeds but notification is lost

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-066 — duplicate event processed by recipient

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-067 — transport receipt mistaken for semantic application

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-068 — required owner rejects or defers revision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-069 — notification sent before owner commit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-070 — outbox record missing after owner commit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-071 — recipient applies event but acknowledgement is lost

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-072 — recipient acknowledgement refers to another intent digest

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group J — visibility and compensation (EXP-627-073–EXP-627-080)

#### EXP-627-073 — consumer combines old and new owner versions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-074 — partial state exposed as globally coherent

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-075 — compensation erases historical commit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-076 — compensation attempted without authority

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-077 — prior complete view is not available during partial publication

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-078 — visibility envelope omits pending owner

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-079 — compensation changes a non-compensable historical fact

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-080 — consumer interprets mixed view as current canonical truth

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group K — contract drift and evidence (EXP-627-081–EXP-627-088)

#### EXP-627-081 — owner API changes after prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-082 — evidence bundle omits owner commit receipt

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-083 — provenance gap prevents reconstructing decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-084 — publication closed while required acknowledgement pending

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-085 — schema changes after frozen intent

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-086 — capability expiry not detected during recovery

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-087 — decision anchor digest differs from receipt

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-088 — audit reconstruction relies on unverified coordinator memory

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group L — resource and termination (EXP-627-089–EXP-627-096)

#### EXP-627-089 — recovery budget exhausted mid-reconciliation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-090 — one owner remains unknown indefinitely

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-091 — staged publication lacks visibility restrictions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-092 — semantic revision closes before publication reconciliation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-093 — retry budget expires while participant is unavailable

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-094 — resource exhaustion drops pending notification

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-095 — repeated restart resets retry count

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-096 — unknown outcome is converted to failure for convenience

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

### Group M — decision and liveness (EXP-627-097–EXP-627-104)

#### EXP-627-097 — durable abort decision followed by commit retry

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-098 — durable commit decision followed by abort request

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-099 — participant reports conflicting outcomes on repeated query

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-100 — decision record unavailable after crash

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-101 — stalled workflow is declared complete by timeout

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-102 — escalation is sent to unauthorized owner

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-103 — liveness timer expires before owner deadline

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-104 — recovery loop makes no progress but remains RUNNING

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged non-atomic publication, durable-decision persistence, owner availability, idempotency, event order, recipient processing, liveness deadlines and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; PLEA; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility, liveness or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

## Acceptance gate

All 104 scenarios must be executed in an isolated protocol simulator and independently reviewed before implementation readiness can be claimed. Structural document checks do not prove transaction safety. No owner adapter, database schema, 2PC, saga runtime, message broker, compensation execution, production write or CI is part of this stage.
