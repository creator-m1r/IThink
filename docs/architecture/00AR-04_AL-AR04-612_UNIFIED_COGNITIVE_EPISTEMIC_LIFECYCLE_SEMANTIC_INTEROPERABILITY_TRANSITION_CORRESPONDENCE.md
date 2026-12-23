# AL-AR04-612 — Unified Cognitive Epistemic Lifecycle Semantic Interoperability and Transition Correspondence

**Identifier:** AL-AR04-612 / AL-612.  
**Parent:** AL-AR04-611, stacked Draft PR #378.  
**Maturity:** L1 documentary architecture; read-only cross-owner semantic interoperability contract.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Repository audit and exact architectural gap

The proposed broad topic "knowledge evolution and claim lifecycle continuity" is already substantially owned. AL-612 MUST NOT recreate or replace these components:

| Owner | Existing canonical responsibility |
|---|---|
| AL-435 | Integrated epistemic self-model, claim/revision/assessment states, state assignment and epistemic transition coordination |
| AL-538 | Memory lifecycle governance: candidate intake, consolidation, retention, revalidation, supersession, archive, access restriction and authorized deletion |
| AL-520 | Cumulative evidence synthesis, Result Records, Evidence Synthesis Dossiers and Knowledge Consolidation Proposals |
| AL-521 | Contradiction episodes, four-valued scoped evidence profiles, reconciliation and conflict resolution dossiers |
| AL-562 | Knowledge revision and contradiction-resolution discipline, competing revision alternatives and epistemic consistency |
| AL-566 | Scientific evidence assessment, ClaimLifecycle, certificate lifecycle, re-evaluation triggers and canonical handoff |
| AL-600 | Revision coordination, owner snapshots, impact closure, revalidation routing and historical reconstruction |
| AL-595 | Temporal knowledge, event ordering, valid time and historical/current distinction |
| AL-512 | Claim/evidence qualification and reality correspondence |
| AL-050/182/183 | Canonical provenance and immutable event/evidence lineage |

**Gap accepted for AL-612:** these owners expose distinct lifecycle vocabularies and distinct semantic axes. A consumer that reads a state label without preserving its owner, object type, policy, scope and transition meaning can commit a category error: treating an evidence-appraisal label as accepted knowledge, a certificate revocation as claim refutation, archive as falsity, a proposal receipt as publication, or a coordination completion as an epistemic transition. Similar lexical labels do not establish semantic equivalence.

AL-612 therefore owns only a **versioned, scope-bound, loss-aware cross-owner lifecycle semantic correspondence contract**, a mapping-conformance audit and read-only explanation/replay. It does not own any source lifecycle, transition, policy, claim, evidence, memory, certificate or canonical state.

## 2. Normative separation of lifecycle axes

A cross-owner state is not one scalar label. It is an orthogonal tuple of native axes, each with its own owner, record type, vocabulary, revision, scope and time:

1. Epistemic relation to a proposition — AL-435.
2. Scientific evidence appraisal / claim lifecycle — AL-566.
3. Scientific certificate validity — AL-566.
4. Memory retention and accessibility lifecycle — AL-538.
5. Evidence synthesis / consolidation proposal workflow — AL-520.
6. Contradiction episode and support/refutation information profile — AL-521.
7. Knowledge revision and conflict-resolution case workflow — AL-562.
8. Cross-owner revision coordination workflow — AL-600.
9. Temporal validity and as-of interpretation — AL-595.
10. Claim/evidence qualification — AL-512.

An axis may be missing, unknown, unavailable, stale, inaccessible, unmapped or not applicable. The tuple must preserve these distinctions. A record may be archived and epistemically accepted; contested and accessible; supported but not certified; certified but due for review; historically valid but currently obsolete; or deleted under a lawful retention operation without implying that its former proposition was false.

## 3. Native vocabulary inventory — do not flatten

### 3.1 AL-435 epistemic states

Preserve the exact AL-435 categories: observed record, reported claim, derived result, inference, hypothesis, assumption, working belief, accepted knowledge, disputed, refuted, unknown, unassessed, unavailable, stale, out of scope and not applicable. They are not a single confidence ladder. ClaimRevision and EpistemicAssessment remain canonical AL-435 records.

### 3.2 AL-566 scientific claim and certificate lifecycles

Preserve ClaimLifecycle values: PROPOSED, SUPPORTED, CORROBORATED, ROBUSTLY_SUPPORTED, CONDITIONALLY_SUPPORTED, CONTESTED, WEAKENED, REFUTED_WITHIN_SCOPE, INSUFFICIENT, NOT_ASSESSABLE, SUPERSEDED and OBSOLETE.

Preserve certificate status separately: ACTIVE, CONDITIONAL, CONTESTED, SUSPENDED, SUPERSEDED and REVOKED. Claim assessment and certificate validity are distinct axes.

### 3.3 AL-538 memory lifecycle

Preserve received/observed, candidate, under review, accepted/consolidated, qualified/scoped, needs revalidation, superseded, deprecated/revoked, archived, access-restricted, deletion-pending and deleted/cryptographically erased. These states govern memory handling and retention, not proposition truth.

### 3.4 Other owner-native workflows

- AL-520 KCP is a versioned proposal, not accepted belief.
- AL-521 CE and TRUE_ONLY/FALSE_ONLY/BOTH/NEITHER are scoped contradiction/evidence structures, not universal claim lifecycle labels.
- AL-562 revision candidates and conflict-resolution dispositions are proposals/case workflow, not canonical claim mutations.
- AL-600 pending/acknowledged/accepted/rejected/partial/closed coordination receipts describe handoff obligations, not epistemic status.
- AL-512 qualification outcomes remain a separate reality-correspondence dimension.

## 4. Lifecycle Correspondence Assertion (LCA)

LCA is a transport/audit assertion, not a global ontology or canonical state registry. Each assertion contains:

- correspondence_id and immutable revision;
- source owner, source record type, source term ID/label, source schema version and exact record revision;
- target owner, target record type, target term ID/label and exact schema version;
- relation kind: EQUIVALENT_FOR_DECLARED_USE, CONDITIONALLY_COMPATIBLE, IMPLIES_WITH_GUARDS, NARROWER_THAN, BROADER_THAN, OVERLAPS, RELATED_BUT_ORTHOGONAL, NON_EQUIVALENT, CONFLICTING_MAPPING, UNMAPPED;
- declared use, domain, scope, population/system, time interval, modality and intended consumer;
- source and target definitions, preconditions, postconditions, exclusions and counterexamples;
- required guard conditions and evidence;
- directionality, composition policy and explicit non-transitivity unless source semantics prove otherwise;
- mapping rationale, supporting references, negative evidence and known limitations;
- owner/reviewer/approver identities, decision IDs and receipts;
- vocabulary/policy provenance, valid time, recorded time, expiry and drift trigger;
- coverage status, unresolved fields, dissent, loss report and package hash.

No mapping is silently applied outside its declared use and scope. No runtime registry or storage implementation is claimed.

## 5. Relation semantics and safe composition

A correspondence relation is not merely a string similarity. EQUIVALENT_FOR_DECLARED_USE requires compatible object type, definitions, scope, guards, modality and postconditions for the exact intended use. CONDITIONALLY_COMPATIBLE and IMPLIES_WITH_GUARDS preserve one-way conditions. NARROWER_THAN and BROADER_THAN are directional. OVERLAPS does not imply substitutability. RELATED_BUT_ORTHOGONAL preserves association without state translation. NON_EQUIVALENT and CONFLICTING_MAPPING prohibit translation. UNMAPPED blocks translation.

Composition across multiple owners is allowed only if every intermediate mapping has compatible object types, scopes, versions, guard conditions and a relation whose formal semantics permit composition. No general transitive closure is assumed. The fact that A maps to B and B maps to C does not imply A maps to C. In particular, similarity mappings, broad/narrow mappings and conditional correspondences must not be chained into equivalence.

## 6. Canonical transition interpretation

A transition is represented as a typed event with source-native before/after state, event kind, initiator, authority, policy, exact scope, evidence, guard outcomes, decision, publication receipt and timestamps. A transition correspondence may explain the relationship between two owner events, but it does not execute, approve or synthesize a transition.

At minimum, preserve the difference between:
- assessment completed vs claim accepted;
- recommendation submitted vs owner decision;
- decision accepted vs canonical publication;
- certificate issued vs claim epistemically accepted;
- certificate revoked vs claim refuted;
- memory archived vs claim obsolete;
- memory deletion vs proposition falsity;
- contradiction case closed vs claim accepted;
- revision coordination closed vs every owner obligation complete;
- new revision exists vs prior revision universally superseded.

## 7. Lifecycle Interoperability Explanation (LIE)

A read-only LIE assembles exact owner-native snapshots at a declared cutoff. It displays each axis independently, source-native values, owner, record identity/revision, event history, policy and schema version, scope, time, evidence references, mapping assertions and receipts. It exposes unmapped states, incompatible axes, partial snapshots, stale schemas, unavailable owners, permission restrictions and dissent.

The LIE is not a new epistemic state, belief, certificate, memory, World Model, event store or transition engine. It cannot infer truth, choose a preferred claim, publish a canonical revision or authorize action.

## 8. Historical interpretation and vocabulary drift

A prior answer or owner decision must be interpreted using the exact mapping and vocabulary versions available at its cutoff. A new mapping may improve current interoperability but cannot rewrite a historical interpretation. Vocabulary changes include term additions/removals, definition changes, guard changes, changed authority, split/merge operations, reused codes and policy updates. Each change creates an impact request to AL-600 and affected owners. Unavailable historical definitions remain unavailable, never reconstructed as fact.

## 9. Twenty-four detailed procedures

### AL612.01 — Establish owner-native lifecycle axis inventory

**Purpose:** Enumerate lifecycle vocabularies and exact revisions from AL-435, AL-538, AL-520, AL-521, AL-562, AL-566 and AL-600 without merging their meanings.

**Inputs:** Owner schema/version receipts, canonical record type, vocabulary term, lifecycle axis, scope, status semantics, valid time and accountable owner.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Version-pinned lifecycle axis inventory with explicit source-native term definitions.

**Failure and recovery:** Unavailable owner schema remains UNKNOWN/UNAVAILABLE; no inferred term definition or guessed default.

**Verification obligation:** Verify each term has one owner, one axis and exact source revision; no canonical vocabulary is rewritten.

### AL612.02 — Classify lifecycle axis before comparing status labels

**Purpose:** Determine whether a label describes epistemic relation, evidence appraisal, certificate validity, memory lifecycle, proposal workflow, conflict status or coordination progress.

**Inputs:** Source-native state label, owner type, record class, process context and schema definition.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Typed axis classification and comparison eligibility.

**Failure and recovery:** Same lexical label across different axes is not treated as semantic equivalence.

**Verification obligation:** Test ACCEPTED as knowledge status versus memory consolidation versus proposal receipt.

### AL612.03 — Preserve native status and event semantics

**Purpose:** Carry source-native status values and lifecycle event types without normalizing away distinctions.

**Inputs:** Owner record snapshot, event ID, prior/current native status, transition kind and event provenance.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Immutable native status capsule with owner-native value and event reference.

**Failure and recovery:** Unknown, deprecated, unrecognized or schema-version-mismatched terms are retained verbatim and marked unmapped.

**Verification obligation:** Verify original label, code, language and schema version remain recoverable.

### AL612.04 — Build scoped cross-owner semantic correspondence

**Purpose:** Describe whether two lifecycle terms are equivalent, narrower, broader, related, conditional, orthogonal, non-equivalent or unmapped in a specified use.

**Inputs:** Two exact owner terms, definitions, object types, scopes, preconditions, postconditions and accountable reviewers.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Versioned correspondence assertion with relation, scope, rationale and limitations.

**Failure and recovery:** No global equivalence is inferred from similar wording; relation remains UNMAPPED if definitions are insufficient.

**Verification obligation:** Test exact correspondence, one-way implication, overlap, lexical false friend and no mapping.

### AL612.05 — Keep epistemic, evidence, memory and process axes orthogonal

**Purpose:** Represent each record's state as a tuple of owner-native axes rather than one flattened lifecycle label.

**Inputs:** AL-435 epistemic state; AL-566 claim lifecycle and certificate status; AL-538 memory lifecycle; AL-520 KCP status; AL-521 conflict state; AL-600 coordination state.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Orthogonal lifecycle state vector with missing axes explicit.

**Failure and recovery:** No single weighted score or scalar status replaces the vector; a transition on one axis does not imply transition on another.

**Verification obligation:** Test archived-but-supported, contested-but-accessible, revoked-certificate-with-unrefuted-claim.

### AL612.06 — Distinguish record state from transition event

**Purpose:** Separate a record's current state from the event that produced it, the decision that authorized it and the receipt that reports it.

**Inputs:** Record snapshot, prior state, event, policy, decision, actor, approver, receipt and timestamps.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Event/state distinction map and linked transition evidence.

**Failure and recovery:** An event such as REVIEW_COMPLETED or HANDOFF_ACCEPTED is not itself a claim epistemic status.

**Verification obligation:** Test completed assessment with no owner decision and accepted handoff with pending claim update.

### AL612.07 — Preserve transition preconditions and guards

**Purpose:** Represent the conditions required for an owner-native transition without executing or inventing it.

**Inputs:** Owner transition definition, source state, target state, policy version, evidence requirements, authority, scope and guard results.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Guard correspondence record with satisfied/unsatisfied/unknown conditions.

**Failure and recovery:** A cross-owner mapping cannot manufacture missing evidence, policy or authority.

**Verification obligation:** Test missing evidence, expired policy, scope mismatch and absent approver.

### AL612.08 — Preserve decision authority and receipt granularity

**Purpose:** Identify which owner may propose, assess, approve, publish, revoke, archive or delete each object and transition.

**Inputs:** Canonical ownership map, delegated authority, reviewer/approver identities, policy, decision ID and owner receipt.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Authority/receipt map bound to exact object and transition.

**Failure and recovery:** Submission, acknowledgement, recommendation, acceptance, publication and canonical mutation remain distinct.

**Verification obligation:** Test recommendation-only result, delegated approval, partial acceptance and unauthorized write attempt.

### AL612.09 — Map AL-435 epistemic state to owner evidence assessments

**Purpose:** Carry scientific and other evidence assessments into AL-435 without converting appraisal categories into accepted knowledge.

**Inputs:** AL-435 claim/revision/assessment refs; AL-566 ClaimLifecycle and certificate; AL-520 KCP; AL-512 qualification receipt.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Conditional mapping with exact claim revision, scope, owner decision and residual limitations.

**Failure and recovery:** SUPPORTED, CORROBORATED or ROBUSTLY_SUPPORTED do not automatically mean AL-435 ACCEPTED KNOWLEDGE.

**Verification obligation:** Test strong evidence assessment without epistemic owner acceptance and scope-limited refutation.

### AL612.10 — Separate claim lifecycle from knowledge certificate lifecycle

**Purpose:** Keep the scientific claim's evidential lifecycle distinct from the certificate's administrative validity and scope.

**Inputs:** AL-566 claim status, certificate status, review triggers, revocation reason, claim revision and evidence cutoff.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Two-axis claim/certificate correspondence view.

**Failure and recovery:** Certificate revocation does not automatically refute a claim; ACTIVE certificate does not guarantee current validity outside its scope.

**Verification obligation:** Test revoked due process defect, suspended due stale evidence, superseded claim with active historical certificate.

### AL612.11 — Separate memory lifecycle from epistemic truth status

**Purpose:** Prevent archive, retention, access restriction, deletion request or retrieval priority from changing whether a claim is supported.

**Inputs:** AL-538 Memory Lifecycle Record, AL-435 epistemic assessment, access policy, retention event and deletion authority.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Independent memory/epistemic status tuple.

**Failure and recovery:** ARCHIVED, ACCESS_RESTRICTED, DELETION_PENDING or DELETED is not FALSE, REFUTED or UNKNOWN; epistemic acceptance does not override deletion policy.

**Verification obligation:** Test archived true historical claim, restricted disputed record and deletion-pending source.

### AL612.12 — Separate synthesis proposal from accepted knowledge transition

**Purpose:** Carry AL-520 KCP and evidence dossier outcomes to epistemic owners without treating proposal workflow as epistemic promotion.

**Inputs:** AL-520 KCP revision, supporting/conflicting/unresolved units, owner receipts and AL-435 decision.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Proposal-to-decision trace with separate proposal and claim-state axes.

**Failure and recovery:** KCP creation, review or acceptance receipt does not mutate canonical claim state absent the AL-435/owner decision.

**Verification obligation:** Test KCP accepted by reviewer but not published by canonical owner.

### AL612.13 — Separate contradiction information state from claim lifecycle

**Purpose:** Map AL-521 BOTH/TRUE_ONLY/FALSE_ONLY/NEITHER evidence profiles and CE outcomes without collapsing them into claim status.

**Inputs:** AL-521 CE revision, scoped assertions, support/refutation profile, resolution outcome and AL-435 claim revision.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Scoped contradiction-to-epistemic correspondence with residual conflict.

**Failure and recovery:** BOTH is not a claim status; NEITHER is not refutation; conflict closure does not automatically imply accepted knowledge.

**Verification obligation:** Test unresolved BOTH with accepted narrower claim and NEITHER after incomplete search.

### AL612.14 — Preserve revision lineage and supersession semantics

**Purpose:** Distinguish new revision, semantic correction, scope narrowing, supersession, retraction, revocation and obsolescence across owner vocabularies.

**Inputs:** Predecessor/successor IDs, semantic delta, effective scope, valid time, reason, evidence and owner decision.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Version lineage correspondence with transition-specific relation.

**Failure and recovery:** A newer version does not automatically supersede an older claim in all scopes or historical intervals.

**Verification obligation:** Test corrected typo, scope narrowing, true historical claim and incompatible replacement.

### AL612.15 — Preserve time and knowledge-as-of cutoffs

**Purpose:** Keep event time, valid time, observation time, publication time, record time and decision time separate when mapping states.

**Inputs:** AL-595 temporal records, AL-600 baseline/event watermarks, AL-435 assessments, AL-566 evidence cutoff and owner snapshots.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Temporal correspondence and as-of lifecycle snapshot.

**Failure and recovery:** Current status cannot be backdated into a historical knowledge state; receipt order alone does not determine event order.

**Verification obligation:** Test late report, retroactive correction, expired certificate and historical validity.

### AL612.16 — Represent partial, conditional and unmapped correspondences

**Purpose:** Expose missing semantics, one-way implications and conditional mappings instead of forcing a total crosswalk.

**Inputs:** Source/target definitions, partial schemas, unsupported values, conditions and reviewer decisions.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Mapping coverage matrix and unmapped frontier.

**Failure and recovery:** No default mapping is applied to an unmapped term; unknown mapping is not equivalence or contradiction.

**Verification obligation:** Test new enum, deprecated state, domain-specific extension and incomplete schema.

### AL612.17 — Validate mapping consistency without global transitive inference

**Purpose:** Check local mapping assertions for contradictions and unsupported chains while respecting each relation's declared semantics.

**Inputs:** Versioned mapping assertions, relation type, scope, source schemes, constraints and mapping provenance.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Conformance findings with invalid, ambiguous, cyclic or unproven chains.

**Failure and recovery:** Only relations whose formal specification supports transitivity may be transitively composed; AL-612 adds no general closure rule.

**Verification obligation:** Test exactMatch chain, closeMatch chain, broad/narrow cycle and incompatible scopes.

### AL612.18 — Preserve owner-specific policy and domain thresholds

**Purpose:** Carry the policy/protocol that defined a transition and prevent cross-domain reuse without explicit adoption.

**Inputs:** Policy ID/version, domain, intended use, risk class, thresholds, review date and owner approval.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Policy lineage and applicability record.

**Failure and recovery:** Thresholds, evidence standards and transition guards are not universal merely because labels match.

**Verification obligation:** Test medical-to-engineering policy transfer and revised policy version.

### AL612.19 — Detect semantic drift in lifecycle vocabularies

**Purpose:** Identify changed definitions, retired codes, new states, changed guards and altered owner responsibilities between schema versions.

**Inputs:** Old/new owner schema, term definitions, changelog, transition rules, migration notes and consumer mappings.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Vocabulary drift report with affected mappings and consumers.

**Failure and recovery:** A renamed term is not presumed semantically unchanged; an unchanged label is not presumed unchanged in meaning.

**Verification obligation:** Test renamed state, reused code, changed precondition and split/merged vocabulary term.

### AL612.20 — Preserve competing mappings and reviewer dissent

**Purpose:** Retain alternative interpretations when two owners or reviewers disagree about the correspondence.

**Inputs:** Mapping candidates, source definitions, rationale, reviewer identity, evidence and owner response.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Dissent-preserving mapping case with competing alternatives.

**Failure and recovery:** Majority vote or lexical similarity cannot settle semantic equivalence; unresolved mapping remains conditional/unmapped.

**Verification obligation:** Test competing exact/close mapping, owner disagreement and revised rationale.

### AL612.21 — Route mapping changes through canonical owners

**Purpose:** Notify affected owners and request review when a mapping changes, without rewriting their records or decisions.

**Inputs:** Mapping revision, consumer inventory, exact affected object revisions, AL-600 impact receipt and owner contracts.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Versioned owner review requests and acknowledgements.

**Failure and recovery:** AL-612 cannot rewrite AL-435/538/520/521/562/566/600 vocabularies, policies or claim states.

**Verification obligation:** Test mapping withdrawal, owner unavailable and partially accepted revised correspondence.

### AL612.22 — Assemble read-only cross-owner lifecycle explanation

**Purpose:** Present why a record has its current multi-axis state, what changed, who authorized it and what remains unresolved.

**Inputs:** Pinned owner snapshots, native events, mapping versions, evidence refs, decisions, receipts and temporal cutoffs.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Read-only Lifecycle Interoperability Explanation (LIE) with per-axis status and provenance.

**Failure and recovery:** The explanation cannot decide truth, promote claims, issue certificates, change memory retention or mutate World Model.

**Verification obligation:** Test query with complete, partial, stale and permission-restricted owner snapshots.

### AL612.23 — Reconstruct historical lifecycle interpretation

**Purpose:** Recreate which mapping definitions and owner-native states were available when a past decision or answer was produced.

**Inputs:** Historical schema/mapping versions, event order, owner snapshots, policy versions, source cutoffs and package hashes.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Point-in-time cross-owner lifecycle replay dossier.

**Failure and recovery:** Current mappings cannot silently reinterpret prior decisions; missing historical mapping artifacts remain explicit.

**Verification obligation:** Test mapping correction after decision, schema removal and out-of-order receipts.

### AL612.24 — Close, defer or reopen lifecycle correspondence review

**Purpose:** Close the mapping review only when semantic coverage, owner receipts, unresolved values and future drift triggers are recorded.

**Inputs:** Mapping revision, coverage matrix, dissent, owner receipts, drift triggers, replay package and AL-600 impact receipt.

**Operations:**
1. Resolve exact source/target owners, object types, native vocabulary definitions, schema versions and record revisions. Bind to one Cognitive Identity, Task ID and immutable Working State version.
2. Preserve source-native status, transition event, scope, policy, timestamps, actor, authority and owner receipt. Never replace the native term with a crosswalk label.
3. Classify the lifecycle axis before comparing labels. Determine whether the comparison concerns proposition epistemic relation, evidence appraisal, certificate, memory, proposal, contradiction, coordination or temporal validity.
4. Construct a correspondence assertion only for a declared consumer/use and exact scope. Record relation direction, guards, pre/postconditions, evidence, exclusions and composition constraints.
5. Validate mapping completeness and semantic loss. Unknown, unsupported, unavailable or unmapped values remain visible and block automatic translation.
6. Preserve dissent, competing mappings, policy provenance and owner decisions. Do not treat lexical similarity, majority agreement or a generated crosswalk as authority.
7. Assemble a read-only explanation or owner review request. Any mapping change is versioned and routed through AL-600 to affected canonical owners.
8. Retain historical mapping snapshots, event order, receipts, hashes and replay material. Do not mutate canonical owner state.

**Output:** Review closure/defer/reopen receipt with explicit limitations.

**Failure and recovery:** Closure means mapping review disposition only, never acceptance of a claim, scientific consensus or lifecycle completion in another owner.

**Verification obligation:** Test full coverage, critical unmapped state and late owner correction.

## 10. Maturity and explicit non-claims

L1 documentary architecture and read-only cross-owner semantic interoperability contract only. The 24 procedures, 240 invariants, 24 views and 96 validation scenarios are specification artifacts; all scenarios are NOT_STARTED. No new claim lifecycle, memory lifecycle, evidence synthesis, contradiction engine, certificate authority, transition engine, global ontology, mapping database, runtime integration or canonical mutation is implemented or claimed. No GitHub Actions workflow is added or invoked.
