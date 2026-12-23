# AL-630 — Cross-Owner Contract Composition Validation Plan

**Maturity:** L1 documentary validation design. Every scenario is **NOT_STARTED**. No solver, checker, runtime, owner API or production environment is contacted.

## Validation rules

- Construct isolated synthetic components with explicit assume/guarantee contracts, typed interfaces, distinct owner versions and declared environment boundaries.
- Use contract semantics with documented satisfaction, refinement and composition operators; do not mix frameworks without a translation proof.
- Keep safety, liveness, performance, availability, durability, probability, security and epistemic status as separate dimensions.
- Include positive/negative cases, circular dependencies, environmental assumptions, concurrency, failures, stale versions and scope restrictions.
- Every top-level claim must trace to exact component premises and discharged proof obligations.
- A test is not a universal proof; a formal result remains conditional on axioms, model, checker and scope.
- No scenario is marked passed until executed and independently reviewed.

## Scenario matrix

### Group A — identity and authority

#### EXP-630-001 — resolve a noncanonical contract

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-002 — divergent revisions share one identifier

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-003 — contract authority is missing

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-004 — interface version changes mid-assessment

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group B — assumption semantics

#### EXP-630-005 — environment assumption is implicit

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-006 — assumption scope exceeds evidence

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-007 — assumption is circularly justified

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-008 — assumption is treated as unconditional fact

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group C — guarantee semantics

#### EXP-630-009 — guarantee omits enabling assumptions

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-010 — probabilistic guarantee becomes deterministic

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-011 — safety is confused with progress

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-012 — local guarantee is presented as global

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group D — interface matching

#### EXP-630-013 — producer output type mismatches consumer input

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-014 — units or coordinate frames differ

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-015 — required field is optional

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-016 — error and timeout semantics disagree

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group E — assumption satisfaction

#### EXP-630-017 — consumer assumption is not entailed upstream

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-018 — assumption depends on unmodeled environment

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-019 — assumption has only statistical support

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-020 — assumption relies on stale configuration

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group F — guarantee entailment

#### EXP-630-021 — component guarantee does not entail requested property

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-022 — guarantee weakened but marked unchanged

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-023 — derived guarantee exceeds weakest premise

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-024 — scope restriction is dropped

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group G — parallel composition

#### EXP-630-025 — parallel assumptions conflict

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-026 — shared output ownership is ambiguous

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-027 — interference invalidates local guarantee

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-028 — components share hidden mutable state

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group H — sequential composition

#### EXP-630-029 — postcondition fails next precondition

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-030 — intermediate transformation is lossy

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-031 — handoff changes modality or uncertainty

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-032 — sequence assumes unsupported ordering

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group I — feedback composition

#### EXP-630-033 — feedback loop has circular assumptions

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-034 — controller relies on unproved plant response

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-035 — feedback delay violates timing contract

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-036 — progress fails under deadlock

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group J — refinement and substitution

#### EXP-630-037 — replacement strengthens assumptions

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-038 — refinement weakens required guarantee

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-039 — replacement adds uncovered behavior

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-040 — substitute changes failure semantics

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group K — contract version drift

#### EXP-630-041 — owner revision changes after composition

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-042 — schema changes without contract revision

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-043 — configuration profile is stale

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-044 — proof reused after dependency drift

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group L — failure and degradation

#### EXP-630-045 — component fails outside declared fault model

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-046 — fallback violates downstream assumptions

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-047 — degraded mode is treated as nominal

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-048 — partial availability promoted to full guarantee

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group M — time and resource budgets

#### EXP-630-049 — local latency exceeds end-to-end deadline

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-050 — resource assumptions double count capacity

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-051 — clock domains are incompatible

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-052 — liveness omits fairness assumptions

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group N — uncertainty and probability

#### EXP-630-053 — probability spaces are incompatible

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-054 — correlated failures assumed independent

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-055 — confidence levels combined without model

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-056 — unknown probability treated as zero

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group O — safety and security composition

#### EXP-630-057 — local access controls do not compose

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-058 — adapter leaks across information-flow boundary

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-059 — monitor guarantee lacks integration assumption

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-060 — one safe state is another component's unsafe input

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group P — causal and visibility compatibility

#### EXP-630-061 — composition assumes unsupported causal order

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-062 — predecessor visibility weaker than consumer needs

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-063 — snapshot guarantees are incomparable

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-064 — causal closure mistaken for atomicity

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group Q — verification semantics

#### EXP-630-065 — receipt scope differs across components

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-066 — result status strengthened at boundary

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-067 — assurance method labels are not equivalent

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-068 — unverified premise hidden by aggregate success

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group R — assumption ownership

#### EXP-630-069 — no canonical assumption owner

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-070 — two owners claim contradictory authority

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-071 — assumption discharge evidence missing

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-072 — assumption silently transferred downstream

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group S — environment closure

#### EXP-630-073 — external actor behavior omitted

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-074 — shared service outside boundary

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-075 — environment event invalidates guarantee

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-076 — boundary excludes required dependency

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group T — circular reasoning

#### EXP-630-077 — A assumes B while B assumes A

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-078 — circular proof lacks independent base

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-079 — mutual assumptions mistaken for satisfaction

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-080 — cycle hidden by flattened graph

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group U — composition algebra

#### EXP-630-081 — composition order changes meaning

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-082 — intermediate abstraction loses constraint

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-083 — associativity assumed without theorem

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-084 — parenthesization hides mismatch

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group V — nonfunctional properties

#### EXP-630-085 — availability combined incorrectly

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-086 — durability inferred from acknowledgment

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-087 — latency percentile composition unsound

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-088 — efficiency omits contention

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group W — proof obligations

#### EXP-630-089 — proof obligation has no owner

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-090 — proof uses stale contract digest

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-091 — solver result not bound to model

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-092 — finite tests presented as universal proof

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group X — top-level derivation

#### EXP-630-093 — top-level guarantee lacks derivation tree

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-094 — mandatory component omitted

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-095 — claim stronger than premises

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-096 — claim scope differs from system scope

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group Y — change impact

#### EXP-630-097 — component change fails to invalidate composition

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-098 — unaffected subproof discarded

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-099 — transitive consumer omitted

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-100 — recomposition reuses obsolete discharge

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

### Group Z — consumer admission

#### EXP-630-101 — consumer uses composition outside purpose

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-102 — receipt treated as authorization

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-103 — consumer ignores restrictions

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

#### EXP-630-104 — consumer cannot reconstruct basis

- **Status:** NOT_STARTED
- **Setup:** Define at least three synthetic canonical components, exact contract/interface/configuration revisions, assumptions and guarantees, typed endpoints, composition topology, environment boundary, requested top-level property, owner evidence and applicable contract semantics. Preserve distinct local failure models and property dimensions.
- **Action:** Introduce the named mismatch or fault. Build composition obligations, evaluate assumption satisfaction and guarantee entailment, check topology/operator semantics, bind evidence to exact versions, and attempt top-level derivation without inventing missing premises.
- **Expected:** Return only a scope-bounded disposition. Unsupported assumptions remain open; incompatible interfaces are rejected; circularity is exposed; restrictions propagate; no local guarantee is strengthened; no unsupported global property is claimed.
- **Evidence:** CCCA, CPM, TAP, TGP, ICM, ASO, GEO, COR, ECA, CWA, CRR, FDCR, TRBC, UCA, SSCA, CCA, VSC, AODR, CPOS, PEB, TLGD, CVE, CDIA, RDR, CCAR, CACB; exact contract digests; interface schemas; proof/model/checker bindings; owner receipts; reviewer disposition.
- **Failure condition:** A mandatory assumption, interface mismatch, unjustified cycle, unsound operator law, stale premise, evidence scope mismatch or unsupported guarantee is hidden, strengthened or treated as satisfied.

## Acceptance gate

All 104 scenarios must eventually be executed in an isolated synthetic contract-composition harness and independently reviewed before implementation readiness can be claimed. Structural document checks do not prove soundness or completeness of a contract algebra. No solver, model checker, synthesis engine, adapter runtime, benchmark, database migration, CI or GitHub Actions workflow is part of AL-630.
