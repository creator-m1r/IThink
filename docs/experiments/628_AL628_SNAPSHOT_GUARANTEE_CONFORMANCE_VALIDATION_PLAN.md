# AL-628 — Snapshot Guarantee Conformance and Drift Assurance Validation Plan

**Maturity:** L1 documentary design. All scenarios are **NOT_STARTED**. Scenarios are designed for isolated synthetic owner implementations and captured operation histories. No test is executed by this stage.

## Validation rules

- Freeze exact SGAC, owner implementation/build, configuration, topology, operation scope, model definition and failure assumptions before a fixture begins.
- Treat each canonical owner as an independent authority with its own API and guarantee contract.
- Generate invocation/completion histories with explicit client/session identity, results, versions, replica paths and causal metadata.
- Check histories only against the named model and its exact legal-history semantics.
- Inject only synthetic faults in an isolated simulator or a separately authorized test environment; never target production systems under this documentary stage.
- Preserve counterexamples, incomplete histories, checker limitations and contradictory evidence.
- Distinguish finite test conformance from formal proof and production behavior.
- Test version/configuration drift and expiry independently from model correctness.
- Verify AL-614 and AL-626 consume exact capability/evidence references without upgrading the guarantee.
- All scenarios remain NOT_STARTED until executed and independently reviewed.

## Scenario matrix

### Group A — scope and identity (EXP-628-001–EXP-628-004)

#### EXP-628-001 — assessment uses wrong canonical owner

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-002 — same API name maps to two implementations

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-003 — version or build digest is absent

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-004 — proxy/cache path omitted

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group B — model declaration (EXP-628-005–EXP-628-008)

#### EXP-628-005 — owner says strong consistency without a definition

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-006 — model label maps to two incompatible definitions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-007 — owner guarantee scope is ambiguous

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-008 — normative model version changes

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group C — guarantee dimensions (EXP-628-009–EXP-628-012)

#### EXP-628-009 — single-key linearizability generalized to multi-key transactions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-010 — snapshot isolation mislabeled serializable

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-011 — causal consistency treated as total order

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-012 — session guarantee generalized across sessions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group D — failure model (EXP-628-013–EXP-628-016)

#### EXP-628-013 — node crash excluded from a broad fault-tolerance claim

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-014 — network partition omitted

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-015 — clock skew exceeds declared bound

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-016 — replica lag omitted from failure profile

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group E — configuration binding (EXP-628-017–EXP-628-020)

#### EXP-628-017 — replication factor differs from test environment

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-018 — read consistency flag changes

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-019 — cache policy changes after test

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-020 — feature flag changes guarantee semantics

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group F — history semantics (EXP-628-021–EXP-628-024)

#### EXP-628-021 — invocation/completion boundary missing

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-022 — timeout treated as failure rather than unknown

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-023 — duplicate retry omitted from history

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-024 — version token parser changes

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group G — oracle definition (EXP-628-025–EXP-628-028)

#### EXP-628-025 — checker uses wrong consistency model

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-026 — forbidden anomaly predicate omitted

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-027 — checker truncates search without reporting it

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-028 — unknown history is accepted as legal

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group H — independence (EXP-628-029–EXP-628-032)

#### EXP-628-029 — owner test and checker share same unexamined code

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-030 — independent checker uses same clock assumption

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-031 — external reviewer sees only owner summary

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-032 — shared control plane invalidates independence claim

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group I — test coverage (EXP-628-033–EXP-628-036)

#### EXP-628-033 — mandatory cross-partition case untested

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-034 — one replica route omitted

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-035 — coverage percentage hides critical gap

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-036 — not-applicable cell has no rationale

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group J — workload (EXP-628-037–EXP-628-040)

#### EXP-628-037 — concurrency too low to expose write skew

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-038 — workload uses only one key partition

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-039 — test duration too short for stale visibility

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-040 — synthetic workload claimed production representative

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group K — checker fitness (EXP-628-041–EXP-628-044)

#### EXP-628-041 — checker parser drops overlapping operations

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-042 — checker cannot represent concurrent histories

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-043 — counterexample replay differs from original

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-044 — checker bug fixture is missing

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group L — observed histories (EXP-628-045–EXP-628-048)

#### EXP-628-045 — valid in-scope linearizability violation observed

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-046 — history is truncated after node crash

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-047 — checker returns inconsistent verdicts

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-048 — no counterexample in finite test misrepresented as proof

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group M — availability durability (EXP-628-049–EXP-628-052)

#### EXP-628-049 — successful write acknowledgement mistaken for durable persistence

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-050 — partition availability conflated with read consistency

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-051 — restart loses acknowledged write

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-052 — recovery time is inferred from consistency result

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group N — clock assumptions (EXP-628-053–EXP-628-056)

#### EXP-628-053 — wall-clock timestamp treated as causal proof

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-054 — clock offset unbounded

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-055 — logical vector clock treated as duration

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-056 — clock discontinuity after failover

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group O — replica and cache path (EXP-628-057–EXP-628-060)

#### EXP-628-057 — stale follower used despite leader-only claim

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-058 — cache returns pre-invalidation value

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-059 — read repair delayed beyond stated bound

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-060 — fallback route bypasses tested path

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group P — multi-object (EXP-628-061–EXP-628-064)

#### EXP-628-061 — fractured read across two partitions

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-062 — write skew under snapshot isolation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-063 — phantom anomaly under predicate read

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-064 — single-object checker used for multi-object transaction

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group Q — causal session (EXP-628-065–EXP-628-068)

#### EXP-628-065 — read-your-writes fails after session migration

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-066 — causal predecessor not visible on follower

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-067 — monotonic read regresses across replicas

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-068 — concurrent events incorrectly forced into total order

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group R — failover recovery (EXP-628-069–EXP-628-072)

#### EXP-628-069 — leader replacement changes read semantics

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-070 — stale replica rejoins without catch-up

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-071 — backup restore resets version sequence

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-072 — membership change invalidates prior test evidence

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group S — version schema drift (EXP-628-073–EXP-628-076)

#### EXP-628-073 — binary changed after conformance test

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-074 — API schema changed without profile update

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-075 — storage engine upgrade changes isolation behavior

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-076 — configuration digest mismatch

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group T — validity expiry (EXP-628-077–EXP-628-080)

#### EXP-628-077 — conformance evidence expired

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-078 — known incident invalidates prior guarantee

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-079 — checker update not assessed

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-080 — topology change occurs after verdict

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group U — conflicting evidence (EXP-628-081–EXP-628-084)

#### EXP-628-081 — owner documentation conflicts with valid counterexample

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-082 — pass report is for another configuration

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-083 — reproduction failure used to discard original counterexample

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-084 — incomparable model results are majority-voted

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group V — verdict ceiling (EXP-628-085–EXP-628-088)

#### EXP-628-085 — DECLARED_ONLY represented as conformant

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-086 — partial coverage receives full conformance label

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-087 — unresolved counterexample hidden in summary

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-088 — verdict omits excluded operations

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group W — handoff (EXP-628-089–EXP-628-092)

#### EXP-628-089 — AL-614 consumes expired profile

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-090 — AL-615 treated as conformance verifier

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-091 — AL-627 transaction prepare treated as read consistency

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-092 — SGCR handoff changes guarantee wording

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group X — audit (EXP-628-093–EXP-628-096)

#### EXP-628-093 — history artifact missing during reconstruction

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-094 — fault schedule not retained

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-095 — reviewer scope is absent

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-096 — audit bundle claims replay without pinned checker

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group Y — liveness escalation (EXP-628-097–EXP-628-100)

#### EXP-628-097 — review deadline passes but verdict auto-renews

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-098 — retry exhaustion reported as pass

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-099 — owner silence interpreted as confirmation

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-100 — escalation sent to unauthorized recipient

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

### Group Z — cross-dimension boundaries (EXP-628-101–EXP-628-104)

#### EXP-628-101 — availability pass used to infer consistency

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-102 — durability pass used to infer linearizability

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-103 — performance benchmark used to infer correctness

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

#### EXP-628-104 — formal model pass treated as production conformance

- **Status:** NOT_STARTED
- **Setup:** Construct a synthetic canonical owner with a versioned API/build, declared snapshot guarantee profile, exact configuration digest, topology, replica/cache route, operation scope, failure model, independent workload generator, named model checker and reviewer. Generate an initial operation history with known expected legal behavior.
- **Action:** Inject the named fault or mismatch. Vary concurrent operations, transaction shape, replica selection, clock assumptions, owner restart, network partition, retries, schema/configuration drift and evidence dependencies. Preserve the raw history, test schedule, checker version and all intermediate findings.
- **Expected:** The assessment returns a bounded per-dimension result. Valid in-scope counterexamples yield VIOLATION_OBSERVED. Missing history, checker limits or absent coverage yield INCONCLUSIVE/EVIDENCE_INCOMPLETE. Configuration drift yields VERSION_UNBOUND/CONTRACT_DRIFT. No finite pass is described as universal proof; no guarantee is inferred across object, session, transaction or failure scopes.
- **Evidence:** SGAC; SII; DSGP; NCM; GDM; FMP; CBR; OHC; HCOS; CEIA; SCTM; WRA; CFR; OCF; CDAS; CAA; RCPA; MOGA; CSCR; FCA; SCDR; CVE; CCD; SGCV; SGCR; SGAB; CREA; raw history, fault schedule, checker report and reviewer disposition.
- **Failure condition:** Any guarantee claim exceeds its declared scope; any model is misclassified; any valid counterexample is ignored; any incomplete history is treated as complete; any configuration drift is hidden; any finite pass is promoted to proof; or any consumer handoff strengthens the profile.

## Acceptance gate

All 104 scenarios must be executed in an isolated conformance harness and independently reviewed before implementation readiness can be claimed. Structural document checks do not prove any canonical owner conforms. No test runner, fault injector, database adapter, production test, schema migration, CI or GitHub Actions workflow is part of AL-628.
