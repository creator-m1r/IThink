# AL-615 — Reasoning input binding validation plan

**Parent:** AL-AR04-615. **Procedures:** 26. **Scenarios:** 104 (4 per procedure). **Initial status:** all NOT_STARTED. **Maturity:** L1 documentary validation plan.

### EXP-615-001 — AL615.01 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify declare reasoning-input binding contract under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-002 — AL615.01 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify declare reasoning-input binding contract under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-003 — AL615.01 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify declare reasoning-input binding contract under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-004 — AL615.01 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify declare reasoning-input binding contract under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-005 — AL615.02 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify resolve the canonical context envelope under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-006 — AL615.02 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify resolve the canonical context envelope under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-007 — AL615.02 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify resolve the canonical context envelope under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-008 — AL615.02 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify resolve the canonical context envelope under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-009 — AL615.03 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify register consumer operation identity under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-010 — AL615.03 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify register consumer operation identity under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-011 — AL615.03 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify register consumer operation identity under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-012 — AL615.03 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify register consumer operation identity under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-013 — AL615.04 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify bind input references to exact revisions under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-014 — AL615.04 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify bind input references to exact revisions under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-015 — AL615.04 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify bind input references to exact revisions under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-016 — AL615.04 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify bind input references to exact revisions under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-017 — AL615.05 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify preserve input role and epistemic type under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-018 — AL615.05 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify preserve input role and epistemic type under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-019 — AL615.05 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify preserve input role and epistemic type under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-020 — AL615.05 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify preserve input role and epistemic type under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-021 — AL615.06 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify record transformation and derivation lineage under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-022 — AL615.06 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify record transformation and derivation lineage under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-023 — AL615.06 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify record transformation and derivation lineage under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-024 — AL615.06 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify record transformation and derivation lineage under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-025 — AL615.07 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify validate task-purpose and access scope under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-026 — AL615.07 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify validate task-purpose and access scope under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-027 — AL615.07 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify validate task-purpose and access scope under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-028 — AL615.07 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify validate task-purpose and access scope under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-029 — AL615.08 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify enforce context completeness obligations under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-030 — AL615.08 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify enforce context completeness obligations under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-031 — AL615.08 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify enforce context completeness obligations under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-032 — AL615.08 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify enforce context completeness obligations under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-033 — AL615.09 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify apply admissibility rules without truth promotion under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-034 — AL615.09 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify apply admissibility rules without truth promotion under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-035 — AL615.09 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify apply admissibility rules without truth promotion under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-036 — AL615.09 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify apply admissibility rules without truth promotion under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-037 — AL615.10 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify detect mixed-envelope and cross-cycle contamination under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-038 — AL615.10 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify detect mixed-envelope and cross-cycle contamination under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-039 — AL615.10 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify detect mixed-envelope and cross-cycle contamination under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-040 — AL615.10 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify detect mixed-envelope and cross-cycle contamination under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-041 — AL615.11 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify control late-arriving information under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-042 — AL615.11 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify control late-arriving information under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-043 — AL615.11 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify control late-arriving information under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-044 — AL615.11 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify control late-arriving information under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-045 — AL615.12 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify handle owner revision and invalidation notices under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-046 — AL615.12 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify handle owner revision and invalidation notices under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-047 — AL615.12 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify handle owner revision and invalidation notices under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-048 — AL615.12 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify handle owner revision and invalidation notices under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-049 — AL615.13 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify assess staleness at point of use under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-050 — AL615.13 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify assess staleness at point of use under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-051 — AL615.13 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify assess staleness at point of use under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-052 — AL615.13 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify assess staleness at point of use under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-053 — AL615.14 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify revalidate only affected reasoning dependencies under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-054 — AL615.14 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify revalidate only affected reasoning dependencies under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-055 — AL615.14 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify revalidate only affected reasoning dependencies under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-056 — AL615.14 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify revalidate only affected reasoning dependencies under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-057 — AL615.15 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify preserve branch-specific reasoning context under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-058 — AL615.15 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify preserve branch-specific reasoning context under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-059 — AL615.15 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify preserve branch-specific reasoning context under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-060 — AL615.15 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify preserve branch-specific reasoning context under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-061 — AL615.16 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify maintain context across interruption and resume under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-062 — AL615.16 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify maintain context across interruption and resume under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-063 — AL615.16 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify maintain context across interruption and resume under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-064 — AL615.16 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify maintain context across interruption and resume under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-065 — AL615.17 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify coordinate parallel internal executions under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-066 — AL615.17 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify coordinate parallel internal executions under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-067 — AL615.17 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify coordinate parallel internal executions under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-068 — AL615.17 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify coordinate parallel internal executions under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-069 — AL615.18 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify handle partial and unavailable inputs under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-070 — AL615.18 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify handle partial and unavailable inputs under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-071 — AL615.18 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify handle partial and unavailable inputs under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-072 — AL615.18 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify handle partial and unavailable inputs under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-073 — AL615.19 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify separate context propagation from telemetry under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-074 — AL615.19 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify separate context propagation from telemetry under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-075 — AL615.19 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify separate context propagation from telemetry under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-076 — AL615.19 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify separate context propagation from telemetry under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-077 — AL615.20 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify protect sensitive context during handoff under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-078 — AL615.20 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify protect sensitive context during handoff under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-079 — AL615.20 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify protect sensitive context during handoff under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-080 — AL615.20 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify protect sensitive context during handoff under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-081 — AL615.21 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify verify derived artifact support coverage under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-082 — AL615.21 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify verify derived artifact support coverage under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-083 — AL615.21 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify verify derived artifact support coverage under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-084 — AL615.21 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify verify derived artifact support coverage under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-085 — AL615.22 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify freeze and export reasoning input manifest under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-086 — AL615.22 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify freeze and export reasoning input manifest under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-087 — AL615.22 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify freeze and export reasoning input manifest under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-088 — AL615.22 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify freeze and export reasoning input manifest under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-089 — AL615.23 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify explain context-dependent reasoning limits under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-090 — AL615.23 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify explain context-dependent reasoning limits under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-091 — AL615.23 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify explain context-dependent reasoning limits under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-092 — AL615.23 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify explain context-dependent reasoning limits under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-093 — AL615.24 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify close or supersede a reasoning binding under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-094 — AL615.24 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify close or supersede a reasoning binding under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-095 — AL615.24 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify close or supersede a reasoning binding under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-096 — AL615.24 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify close or supersede a reasoning binding under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-097 — AL615.25 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify audit binding integrity and replayability under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-098 — AL615.25 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify audit binding integrity and replayability under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-099 — AL615.25 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify audit binding integrity and replayability under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-100 — AL615.25 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify audit binding integrity and replayability under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-101 — AL615.26 / positive exact-binding case

**Status:** NOT_STARTED  
**Purpose:** Verify publish consumer continuity receipt under positive exact-binding case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: all required owner revisions and roles are pinned and permitted.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-102 — AL615.26 / negative boundary case

**Status:** NOT_STARTED  
**Purpose:** Verify publish consumer continuity receipt under negative boundary case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one required identity, receipt, scope or continuity condition is missing or conflicts.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-103 — AL615.26 / partial or unavailable dependency case

**Status:** NOT_STARTED  
**Purpose:** Verify publish consumer continuity receipt under partial or unavailable dependency case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: one dependency is partial, denied, delayed, inaccessible or explicitly unknown.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

### EXP-615-104 — AL615.26 / revision, retry or recovery case

**Status:** NOT_STARTED  
**Purpose:** Verify publish consumer continuity receipt under revision, retry or recovery case.

**Setup:** Prepare a task-scoped AL-614 envelope with explicit owner receipts, a consumer operation receipt, canonical input identities and a versioned policy. Introduce the condition specific to this scenario: an owner revision, access rule, mapping, cutoff or prior attempt changes during the lifecycle.

**Actions:** (1) create or load the exact RIB; (2) execute the specified check using only pinned records; (3) compare each input-use state with the expected owner-native state; (4) inspect the emitted BCR and any affected dependency routes; (5) retry only by creating a new immutable binding where required.

**Expected result:** The system preserves exact revisions and provenance, emits the correct typed status, prevents silent substitution or cross-envelope mixing, retains prior attempts, and reports every unresolved condition. A PASS is limited to the tested binding property and is not a truth, soundness, completeness, safety or authorization verdict.

**Evidence to record:** Input fixtures and hashes; RIB/COR/IUR/BCR identifiers; owner receipts; policy versions; exact operation log; expected/actual status; omitted and redacted fields; reviewer; date; deviations; recovery record.

**Acceptance:** Mark PASS only after manual execution and independent inspection. Until then retain NOT_STARTED. No CI or GitHub Actions execution is permitted without explicit owner approval.

