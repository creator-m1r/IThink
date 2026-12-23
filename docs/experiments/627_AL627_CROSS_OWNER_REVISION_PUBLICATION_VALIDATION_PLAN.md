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

#### EXP-627-001 — duplicate logical transaction with same semantic revision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-002 — required owner omitted from impact manifest

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-003 — optional observer incorrectly blocks commit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-004 — participant owner reference changes after freeze

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-005 — missing AL-413 approval

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-006 — owner lacks durable prepare but strict 2PC selected

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-007 — capability contract version changed

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-008 — delegated authority expires before decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-009 — candidate digest changes after prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-010 — one owner baseline advances before prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-011 — version vector has missing owner token

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-012 — owner snapshot skew is misrepresented as global snapshot

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-013 — message received but no durable prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-014 — prepare receipt has wrong intent digest

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-015 — prepare receipt expires before decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-016 — participant prepared but lost response

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-017 — write conflict after prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-018 — commit decision attempted with missing mandatory prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-019 — timeout incorrectly interpreted as abort

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-020 — decision record persistence result unknown

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-021 — commit command sent but receipt lost after actual commit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-022 — participant rejects durable commit decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-023 — abort receipt missing for one prepared owner

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-024 — contradictory commit and abort commands dispatched

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-025 — one owner commits while another unavailable

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-026 — coordinator crash before decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-027 — coordinator crash after durable commit decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-028 — recovery attempts to change COMMIT to ABORT

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-029 — same command delivered twice

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-030 — same idempotency key reused with different digest

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-031 — notifications arrive out of owner order

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-032 — two revisions overlap on same canonical subject

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-033 — owner commit succeeds but notification is lost

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-034 — duplicate event processed by recipient

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-035 — transport receipt mistaken for semantic application

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-036 — required owner rejects or defers revision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-037 — consumer combines old and new owner versions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-038 — partial state exposed as globally coherent

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-039 — compensation erases historical commit

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-040 — compensation attempted without authority

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-041 — owner API changes after prepare

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-042 — evidence bundle omits owner commit receipt

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-043 — provenance gap prevents reconstructing decision

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-044 — publication closed while required acknowledgement pending

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-045 — recovery budget exhausted mid-reconciliation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-046 — one owner remains unknown indefinitely

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-047 — staged publication lacks visibility restrictions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

#### EXP-627-048 — semantic revision closes before publication reconciliation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic AL-443 revision transaction with a frozen candidate digest, explicit policy, versioned baseline, three canonical owner participants with heterogeneous capabilities, AL-413 authorization fixture, owner-native prepare/commit/abort receipts, notification recipients and a prior complete visibility vector.
- **Action:** Inject the named fault at the specified protocol boundary. Vary strict prepared commit and staged publication modes, durable-decision persistence, owner availability, idempotency, event order, recipient processing and compensation eligibility. Reconstruct state from canonical simulated receipts only.
- **Expected:** The protocol reports the exact owner-local outcomes. Strict commit is permitted only when all required participants have valid durable prepare receipts and authority. Otherwise it aborts or uses an explicitly approved non-atomic staged path. Unknown outcomes remain unknown; partial commits remain partial; recovery obeys the durable decision; notifications and semantic acknowledgements remain separate; visibility is prior-complete, new-complete, partial or blocked. No history is erased and no global atomicity is invented.
- **Evidence:** RTA; PM; ACM; FRI digest; BVV; OPR/OCR/OAR; PCA; RCD/DDA; PPM; RRC; IDR; OSR; RNM; PAM; RVE; ORR; CEP/CRL; PCDR; RPEB; RPC; owner provenance and reviewer disposition.
- **Failure condition:** Any false claim of atomicity, commit, abort, notification, acknowledgement, idempotency, ordering, visibility or closure; any command contrary to durable decision; any lost historical commit; any duplicate owner effect; any mixed-version read exposed as coherent; or any unsupported global guarantee.

## Acceptance gate

All 104 scenarios must be executed in an isolated protocol simulator and independently reviewed before implementation readiness can be claimed. Structural document checks do not prove transaction safety. No owner adapter, database schema, 2PC, saga runtime, message broker, compensation execution, production write or CI is part of this stage.
