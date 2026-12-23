# AL-629 — Cross-Owner Causal Lineage Propagation and Dependency-Closed Visibility Validation Plan

**Maturity:** L1 documentary validation design. Every scenario is **NOT_STARTED**. No live owner, queue, external tool or production environment is contacted.

## Validation rules

- Use isolated synthetic owners with distinct version domains, APIs, replica routes and failure models.
- Generate histories with explicit program order, reads-from, message send/receive, owner version receipts and exact causal parents.
- Keep causal lineage distinct from trace correlation, provenance association, timestamp order, business relation and semantic dependency.
- Preserve incomparable branches; never force a total order without evidence.
- Inject only synthetic faults in a separately authorized isolated harness; this stage does not execute fault injection.
- Validate each required handoff and recipient independently, including semantic application and predecessor visibility.
- Reconcile local owner guarantee profiles from AL-628 without strengthening them.
- Confirm AL-614 and AL-615 consume exact receipt revisions without replacing their canonical contracts.
- All scenarios remain NOT_STARTED until actually executed and independently reviewed.

## Scenario matrix

### Group A — scope and identity (EXP-629-001–EXP-629-004)

#### EXP-629-001 — operation scope spans an unlisted owner

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-002 — same operation name resolves to two owners

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-003 — API version changes during a lineage

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-004 — source or target identity is unresolved

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group B — causal event classes (EXP-629-005–EXP-629-008)

#### EXP-629-005 — program order is confused with timestamp order

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-006 — reads-from relation lacks a source version

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-007 — message send/receive correlation is missing

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-008 — semantic association is incorrectly declared causal

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group C — source context (EXP-629-009–EXP-629-012)

#### EXP-629-009 — source operation omitted an observed predecessor

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-010 — owner frontier is incomplete

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-011 — unobserved background state is added as a dependency

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-012 — source context is reused after its scope changed

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group D — transitive closure (EXP-629-013–EXP-629-016)

#### EXP-629-013 — direct edge is missing

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-014 — transitive summary lacks owner attestation

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-015 — closure contains an impossible ancestor

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-016 — cycle is hidden by a flattened frontier

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group E — fan-in join (EXP-629-017–EXP-629-020)

#### EXP-629-017 — one required branch arrives late

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-018 — parallel branches are incorrectly serialized

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-019 — one branch loses its version binding

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-020 — partial join is marked complete

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group F — synchronous propagation (EXP-629-021–EXP-629-024)

#### EXP-629-021 — RPC receiver drops the causal context

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-022 — context revision differs between request and response

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-023 — receiver claims support but cannot preserve dependencies

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-024 — client pre-check races with target owner update

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group G — asynchronous propagation (EXP-629-025–EXP-629-028)

#### EXP-629-025 — queue redelivery loses original parent

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-026 — message arrives before predecessor

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-027 — transport ACK is mistaken for semantic application

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-028 — dead-letter recovery drops lineage

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group H — process/session continuity (EXP-629-029–EXP-629-032)

#### EXP-629-029 — worker restart loses causal frontier

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-030 — session migration reuses stale context

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-031 — new process is incorrectly treated as same session

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-032 — checkpoint has no durable owner version

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group I — version binding (EXP-629-033–EXP-629-036)

#### EXP-629-033 — read-from version is ambiguous

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-034 — owner revision number is compared across unrelated owners

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-035 — write receipt points to wrong operation

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-036 — schema version changes after lineage capture

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group J — dependency visibility (EXP-629-037–EXP-629-040)

#### EXP-629-037 — dependent result is exposed before predecessor

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-038 — predecessor exists but is not visible at target replica

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-039 — mandatory predecessor is omitted as optional

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-040 — bounded wait expires and is marked success

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group K — read-your-writes (EXP-629-041–EXP-629-044)

#### EXP-629-041 — descendant read omits acknowledged write

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-042 — cross-owner read-your-writes is assumed without contract

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-043 — session routing moves to stale replica

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-044 — write receipt does not identify committed version

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group L — monotonic reads (EXP-629-045–EXP-629-048)

#### EXP-629-045 — later read regresses behind observed predecessor

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-046 — owner counters are treated as globally comparable

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-047 — session identity changes without continuation proof

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-048 — replica failover loses required causal frontier

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group M — concurrency (EXP-629-049–EXP-629-052)

#### EXP-629-049 — wall clock orders concurrent operations

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-050 — queue arrival order creates false happens-before

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-051 — parallel branches are merged without preserving incomparability

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-052 — concurrent update is mistaken for causal predecessor

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group N — retries (EXP-629-053–EXP-629-056)

#### EXP-629-053 — same idempotency key carries a different digest

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-054 — retry creates a new causal parent

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-055 — lost response causes duplicate mutation

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-056 — retry after context expiry silently reuses old frontier

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group O — fan-out (EXP-629-057–EXP-629-060)

#### EXP-629-057 — one required recipient misses the context

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-058 — delivery success counted as semantic visibility

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-059 — optional recipient blocks required closure

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-060 — recipient set changes after operation

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group P — batching (EXP-629-061–EXP-629-064)

#### EXP-629-061 — one batch item loses its ancestry

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-062 — batch order is treated as causal order

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-063 — aggregate output omits one required input frontier

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-064 — partial batch result is marked complete

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group Q — derived views (EXP-629-065–EXP-629-068)

#### EXP-629-065 — cache serves dependent view without predecessor

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-066 — index generation lags source version

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-067 — projection lineage omits one source owner

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-068 — cache invalidation receipt is missing

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group R — external boundaries (EXP-629-069–EXP-629-072)

#### EXP-629-069 — tool response is linked by correlation ID only

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-070 — human acknowledgement is mistaken for applied state

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-071 — external event has no authenticated parent

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-072 — tool retry changes payload under same operation ID

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group S — expiry and retention (EXP-629-073–EXP-629-076)

#### EXP-629-073 — causal context outlives required source retention

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-074 — deleted source is silently reconstructed from cache

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-075 — expired capability profile remains accepted

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-076 — retention restriction is ignored during audit

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group T — metadata recovery (EXP-629-077–EXP-629-080)

#### EXP-629-077 — causal metadata is truncated

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-078 — tampered context digest is accepted

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-079 — timestamp is used to infer missing parent

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-080 — current state is used to invent historical ancestry

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group U — relation integrity (EXP-629-081–EXP-629-084)

#### EXP-629-081 — causal cycle is introduced

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-082 — edge direction is reversed

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-083 — owner sequence contradicts claimed edge

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-084 — semantic reference cycle is confused with operation causality

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group V — owner capability (EXP-629-085–EXP-629-088)

#### EXP-629-085 — owner only declares propagation support

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-086 — AL-628 profile expired

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-087 — target owner cannot enforce dependency visibility

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-088 — replica path differs from tested path

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group W — end-to-end path (EXP-629-089–EXP-629-092)

#### EXP-629-089 — one intermediate hop drops the frontier

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-090 — fan-out path is only partially observed

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-091 — derived projection violates predecessor visibility

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-092 — one owner passes locally but path violates causality

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group X — consumer handoff (EXP-629-093–EXP-629-096)

#### EXP-629-093 — AL-614 consumes a mismatched CCVR revision

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-094 — AL-615 input binding omits causal version refs

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-095 — AL-627 transaction ordering is treated as universal causality

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-096 — consumer upgrades a restricted CCVR

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group Y — audit challenge (EXP-629-097–EXP-629-100)

#### EXP-629-097 — raw operation history is missing

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-098 — reviewer cannot reconstruct a direct edge

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-099 — counterexample is discarded after failed reproduction

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-100 — hidden reasoning trace is demanded instead of operation evidence

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

### Group Z — liveness backpressure (EXP-629-101–EXP-629-104)

#### EXP-629-101 — queue pressure drops causal metadata

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-102 — timeout becomes implicit predecessor satisfaction

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-103 — retry budget exhausts without explicit partial state

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

#### EXP-629-104 — resource exhaustion creates false closure

- **Status:** NOT_STARTED
- **Setup:** Construct at least three synthetic canonical owners with distinct local version counters, APIs, replica routes and failure models. Define a source operation, dependent operations, exact operation IDs, session/process identities, direct causal edges, owner-native read/write receipts, a CCPC, AL-628 capability profiles and consumer visibility contracts. Include independent concurrent branches where relevant.
- **Action:** Introduce the named fault or semantic mismatch across synchronous calls, asynchronous delivery, retries, fan-out/fan-in, restart, replica/cache paths, external handoffs or derived views. Preserve raw histories, payload digests, context revisions, version receipts, owner responses, target visibility and intermediate states.
- **Expected:** The assessment preserves the exact causal frontier without inventing order. Missing ancestry yields UNKNOWN/INCOMPLETE; pending propagation remains pending; unsatisfied predecessor is not visible; valid in-scope dependent exposure before its predecessor yields VIOLATION_OBSERVED. Concurrent branches remain concurrent. Timeout, transport ACK, owner silence and finite successful tests never imply causal closure.
- **Evidence:** CCPC; COIB; CESP; SCC; CDCA; CCJR; SCHC; ACHC; PSCCR; CVB; DCVA; CRYW; CRPR; CBPR; CRIR; CFR; BCLR; DVCVR; ECBR; CCVE; CMRA; CRIA; CPCP; E2ECVA; CCVR; CLAB; CLBA; raw history; payload/context digests; owner versions; delivery and visibility receipts; reviewer disposition.
- **Failure condition:** Any mandatory predecessor is dropped, fabricated, incorrectly ordered, silently expired, incorrectly marked visible or hidden by partial fan-out; any local guarantee is generalized to the end-to-end path without evidence; any consumer receives a stronger claim than the exact CCVR supports.

## Acceptance gate

All 104 scenarios must eventually be executed against isolated synthetic owner adapters and independently reviewed before implementation readiness can be claimed. Structural document checks do not prove cross-owner causal conformance. No test runner, queue, middleware, event broker, fault injector, database adapter, production test, schema migration, CI or GitHub Actions workflow is part of AL-629.
