# AL-AR04-613 — Unified Cognitive Claim-Centric Knowledge Trajectory and Provenance Explanation Projection

**Identifier:** AL-AR04-613 / AL-613.  
**Parent:** AL-AR04-612, stacked Draft PR #379.  
**Maturity:** L1 documentary architecture; read-only cross-owner trajectory projection.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Repository audit and accepted scope

AL-613 is deliberately narrower than "historical knowledge reconstruction". That responsibility already exists:

- **AL-600.35** reconstructs historical knowledge state at a selected cutoff from append-only case events, owner snapshots, receipts and versioned projection rules.
- **AL-600.37** audits end-to-end revision trace and explains final disposition from the case event history, owner decisions, dependency paths and unresolved frontier. AL-600 also owns revision impact, owner snapshots, revalidation routing and post-revision monitoring.
- **AL-435** owns the epistemic self-model, canonical claims, ClaimRevision, EpistemicAssessment, evidence references, state and epistemic decision coordination. It explicitly relies on AL-182/183 for immutable source/event provenance.
- **AL-144** owns execution episodes/events, value lineage, dependency relations, decision records, causal computation models, backward/forward slicing, execution replay and decision explanation. It already has interface contracts for AL-515, AL-516, AL-517, AL-527, AL-528, AL-529 and AL-530.
- **AL-612** owns cross-owner lifecycle semantic correspondence and native-axis preservation; its LIE is a lifecycle interoperability view, not a claim biography.
- **AL-595** owns temporal semantics; AL-050/182/183 retain canonical provenance; AL-520 evidence synthesis; AL-521 contradiction; AL-566 scientific appraisal and certificate lifecycle; AL-538 memory retention and deletion; AL-611 scientific disagreement; AL-601 uncertainty; AL-597 semantic interpretation; AL-600 revision coordination.

**Accepted gap:** a claim-centric, cross-lifecycle, longitudinal read-only projection that joins references to the above canonical owner records into a single navigable trajectory for one claim or linked revision family. It must include ordinary knowledge acquisition and inference, not only revision-coordination cases; connect scientific evidence and hypothesis testing with the claim's semantic revisions, temporal applicability, memory accessibility and computation provenance; and produce evidence-bounded explanations with clause-level source traceability.

AL-613 does NOT create a second event ledger, provenance graph, causal graph, claim registry, memory, contradiction engine, evidence synthesis engine, revision coordinator, temporal reasoner, replay engine or belief revision operator. It does not duplicate AL-600's case-centric historical reconstruction or AL-144's execution-centric causal reconstruction. It composes read-only references and owner receipts into a **claim-centric projection**.

## 2. Three distinct reconstruction perspectives

| Perspective | Canonical owner | Question answered | AL-613 relationship |
|---|---|---|---|
| Revision-case reconstruction | AL-600 | What changed in this coordination case, who revalidated it and what is the case disposition? | References case IDs, snapshots, receipts and impact results. |
| Execution/decision reconstruction | AL-144 | What happened in this execution episode and which recorded computations/data influenced the result? | References execution/value/decision traces; never replays execution itself. |
| Claim-centric knowledge trajectory | AL-613 | Through which evidence, interpretations, inferences, assessments, tests and owner decisions did this claim's current history develop? | Composes a read-only longitudinal view across owners. |

These perspectives may overlap in source records but are not interchangeable. AL-613 cannot replace an AL-600 case dossier or an AL-144 execution explanation.

## 3. Trajectory subject and projection contract

A trajectory is keyed by a canonical AL-435 claim identity plus an explicitly owner-confirmed set of linked revisions/variants. A query MUST declare:
- claim ID and identity resolution receipts;
- proposition/revision family and requested question;
- as-of cutoff and temporal interpretation;
- domain, population, condition, unit, modality and intended-use scope;
- owner systems to query and permitted access;
- requested depth (summary, evidence lineage, inference lineage, full history);
- projection schema and mapping versions;
- privacy, retention and disclosure policy;
- completeness and uncertainty acceptance criteria.

The output is a **Trajectory Projection Manifest (TPM)** plus read-only event/link projections. TPM contains query identity, source owner anchors, per-owner revisions/watermarks/read times, mapping versions, temporal model version, projection version, content hashes, coverage and unresolved frontier. It contains references and derived view metadata, not copies of canonical records.

## 4. Event and relationship semantics

Trajectory nodes preserve native record identity, owner, record type, revision, event kind, source-native status, actor/agent, policy, evidence, scope, time fields, provenance and access state. Trajectory edges preserve relation type, direction, scope, evidence class, source owner and exact revisions.

At minimum distinguish:
- observation occurred;
- report was published;
- source was acquired by IThink;
- evidence was assessed;
- evidence was eligible for a decision;
- evidence was actually used;
- hypothesis was proposed;
- test was planned;
- test was executed;
- result was observed;
- inference was derived;
- claim revision was proposed;
- owner accepted/published revision;
- certificate was issued/revoked;
- memory was consolidated/archived/deleted;
- coordination case was opened/closed;
- trajectory projection was generated.

These are different events. A source publication does not imply acquisition; acquisition does not imply assessment; assessment does not imply actual use; a proposed revision does not imply publication; a projection does not mutate any of these records.

## 5. Temporal model and ordering

The projection supports partial order, not an invented total timeline. It preserves event time, valid time, publication time, acquisition/receipt time, assessment time, decision time and record time. Clock uncertainty, time-zone interpretation, coarse timestamps, logical clocks, owner sequence numbers and temporal intervals are recorded independently. Two events may be concurrent or incomparable. Temporal precedence alone is not causal influence.

As-of queries distinguish:
1. what occurred in the world by cutoff;
2. what had been published by cutoff;
3. what had been acquired by the system by cutoff;
4. what had been assessed by cutoff;
5. what had been authorized for use by cutoff;
6. what was legitimately available to the system's decision process by cutoff.

A later-acquired document describing an earlier event must not be represented as knowledge already available at the earlier time.

## 6. Provenance, inference and explanation boundaries

PROV-DM's separation of entities, activities, agents, derivations, usage and generation supports the projection's provenance links; its revision relation connects a revised entity to its predecessor but does not itself assert semantic equivalence or truth. OWL-Time provides temporal entities and interval relations; it does not turn temporal precedence into causality. AL-144 remains the owner of computation/decision causality and AL-050/182/183 remain provenance authorities.

Every explanation clause is classified as one of:
- DIRECT_OWNER_FACT — exact owner record/receipt says this;
- SOURCE_ASSERTION — an external source or actor asserted this;
- DERIVED_PROJECTION — deterministic composition from pinned owner records;
- OWNER_CLASSIFICATION — canonical owner supplied this interpretation;
- AL613_VIEW_CLASSIFICATION — local display grouping only;
- INFERRED_RELATION — inference with explicit rule, premises and uncertainty;
- UNKNOWN_OR_UNAVAILABLE — required record is absent or inaccessible.

An AL-613 narrative may not state a causal explanation unless the relevant canonical causal owner has supplied an appropriately scoped causal record. It may say "event A preceded event B" when temporal evidence supports that statement; it may not say "A caused B" from order alone.

## 7. Completeness and missing history

Trajectory completeness is a vector, not a single percentage: subject identity, owner coverage, temporal coverage, provenance coverage, evidence coverage, revision coverage, inference coverage, semantic mapping coverage, access coverage and explanation traceability. Missing, inaccessible, deleted, corrupt, not-yet-indexed, not-assessed, not-reported, unmapped and not-applicable are separate conditions.

A visually continuous timeline is not a completeness guarantee. No synthetic event is inserted to fill a gap. Current owner state is never substituted for a missing historical snapshot. A reconstruction may be PARTIAL, INCOMPLETE, BLOCKED or NON_REPRODUCIBLE while still returning the known portion.

## 8. Twenty-six detailed procedures

### AL613.01 — Resolve the trajectory subject and canonical claim identity

**Purpose:** Establish which exact canonical claim, revision family or linked variant the trajectory concerns before acquiring history.

**Inputs:** AL-435 claim ID/revision; proposition snapshot; stable owner identity; aliases; explicit SAME_OBJECT/NEW_REVISION/LINKED_VARIANT/SUPERSEDES receipts.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Subject manifest with identity confidence, exact revisions and unresolved identity frontier.

**Failure and recovery:** Alias collision, missing owner identity or incompatible proposition snapshots yield IDENTITY_UNRESOLVED; no fuzzy merge.

**Verification obligation:** Independent reviewers resolve the same subject from the same owner receipts; no distinct claims are merged.

### AL613.02 — Declare trajectory question, purpose and cutoff

**Purpose:** Bind the requested explanation to a precise question, audience, temporal cutoff and permitted scope.

**Inputs:** Subject manifest; user question; requested as-of time; scope; access policy; consumer purpose.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Trajectory query contract with question type, cutoff, scope, depth and disclosure constraints.

**Failure and recovery:** Ambiguous question, unsupported cutoff or unauthorized scope remains PARTIAL/BLOCKED.

**Verification obligation:** Query contract is sufficient to reproduce the same retrieval boundary.

### AL613.03 — Acquire owner-native trajectory anchors

**Purpose:** Retrieve references to existing records from canonical owners without copying their stores or manufacturing missing events.

**Inputs:** AL-435 ClaimRevision/EpistemicAssessment; AL-050/182/183 provenance refs; AL-520 synthesis; AL-521 contradiction; AL-566 assessment/certificate; AL-538 memory lifecycle; AL-600 coordination; AL-144 execution traces; AL-612 mappings.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Owner-pinned anchor manifest with per-owner watermark, revision, read time, completeness and access result.

**Failure and recovery:** Unavailable owner remains UNAVAILABLE; do not substitute current state or infer absent history.

**Verification obligation:** Every anchor has owner, record ID, revision, response receipt and retrieval time.

### AL613.04 — Classify trajectory event kinds and evidential roles

**Purpose:** Distinguish observations, reports, transformations, inferences, hypotheses, assessments, decisions, publications, memory operations and coordination events.

**Inputs:** Owner-native event types, schemas, record types, AL-612 lifecycle correspondence and provenance metadata.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Typed trajectory event catalogue; native event labels remain intact.

**Failure and recovery:** Unknown event type is retained as opaque/unmapped; no forced normalization.

**Verification obligation:** Each event is classified by type and role without changing its canonical owner representation.

### AL613.05 — Resolve event identity, duplication and alternate descriptions

**Purpose:** Identify duplicate references, alternate representations and multiple views of the same event without collapsing distinct occurrences.

**Inputs:** Event IDs, owner identity, source hashes, payload hashes, alternate/specialization links, correlation IDs and exact revision.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Event identity map with SAME_EVENT, ALTERNATE_DESCRIPTION, DUPLICATE_REFERENCE, DISTINCT_EVENT or UNRESOLVED decisions.

**Failure and recovery:** Matching timestamps or payload similarity alone cannot prove same event; unresolved collisions remain separate.

**Verification obligation:** Identity decisions are evidence-backed and reversible by new mapping revision.

### AL613.06 — Construct provenance-preserving trajectory links

**Purpose:** Connect trajectory anchors using owner-declared derivation, attribution, usage, generation, revision, support, contradiction, assessment and decision links.

**Inputs:** Canonical provenance relations; AL-144 execution links; AL-520 evidence dependencies; AL-521 contradiction references; AL-435 claim lineage.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Typed link set with source owner, relation, direction, scope, exact revisions and provenance.

**Failure and recovery:** No inferred edge from mere co-occurrence, citation or temporal adjacency.

**Verification obligation:** Every link resolves to canonical relation evidence; unsupported edges are absent or explicitly hypothetical.

### AL613.07 — Build a partial-order temporal sequence

**Purpose:** Order events using owner event sequence, logical clocks, valid time, recorded time, publication time and temporal relations while retaining concurrency.

**Inputs:** Event time fields; sequence numbers; logical clocks; clock uncertainty; valid intervals; OWL-Time-compatible interval relations; owner watermarks.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Temporal partial order with BEFORE/AFTER/MEETS/OVERLAPS/UNKNOWN relations and incomparable event pairs.

**Failure and recovery:** Do not impose a total order when evidence supports only partial order; conflicting clocks remain explicit.

**Verification obligation:** No ordering claim exceeds the temporal evidence; incomparable events remain incomparable.

### AL613.08 — Separate occurrence time from knowledge availability

**Purpose:** Determine what happened when versus when the system could access, record, assess or legitimately use the information.

**Inputs:** Observation/event time; source publication time; acquisition time; system receipt time; assessment time; decision time; valid-time interval; cutoff.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Dual/ multi-temporal event availability profile and knowledge-as-of eligibility labels.

**Failure and recovery:** Late arrival cannot be backdated into prior system knowledge; publication does not imply acquisition.

**Verification obligation:** As-of reconstruction excludes records unavailable at cutoff and preserves later-arriving historical reports.

### AL613.09 — Reconstruct claim revisions and semantic deltas

**Purpose:** Show how proposition meaning changed across claim revisions without assuming that each new revision is a simple textual edit.

**Inputs:** AL-435 ClaimRevision snapshots; semantic fingerprints; AL-597 interpretation refs; AL-612 correspondence; owner-approved predecessor/successor links.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Revision lineage with field-level semantic delta across entities, relations, quantifiers, units, modality, population, domain and time.

**Failure and recovery:** Text similarity alone cannot establish identity or supersession; missing semantic dimensions remain unknown.

**Verification obligation:** Every claimed delta cites exact before/after snapshots and owner relation.

### AL613.10 — Attach evidence arrivals and evidence-use episodes

**Purpose:** Distinguish evidence that existed, evidence that was acquired, evidence that was assessed and evidence actually used in a specific claim assessment.

**Inputs:** AL-050/182/183 provenance; AL-520 Result Records/EDG; AL-512 qualification; AL-566 assessments; AL-435 evidence refs.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Evidence-to-claim trajectory with separate existence, acquisition, assessment, eligibility and actual-use edges.

**Failure and recovery:** Citation does not prove actual use; available evidence is not automatically considered evidence.

**Verification obligation:** Every actual-use edge has an owner receipt or exact assessment reference.

### AL613.11 — Represent inference and transformation lineage

**Purpose:** Expose the derivation path from source records through transformations and inferential steps to a claim revision.

**Inputs:** AL-144 value/version lineage and execution events; AL-435 inference records; rules, model versions, inputs, outputs and replay refs.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Inference lineage subgraph with reproducibility class, missing steps and exact tool/rule versions.

**Failure and recovery:** Do not claim deterministic replay where nondeterministic inputs, hidden state or missing events exist.

**Verification obligation:** Every derived node is linked to its recorded producer or marked ORIGIN_UNKNOWN.

### AL613.12 — Attach hypothesis formation and discriminating tests

**Purpose:** Show when candidate explanations were proposed, which alternatives existed, and which tests actually discriminated among them.

**Inputs:** AL-106/519 hypothesis/inquiry refs; AL-521 contradiction dossiers; AL-566 test/replication assessments; experiment records and outcomes.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Hypothesis branch lineage with predicted observations, test plan, observed result and unresolved alternatives.

**Failure and recovery:** Post-hoc explanation is not represented as a pre-registered prediction; failed or unperformed tests remain distinct.

**Verification obligation:** Each test links to a prior or later hypothesis event with temporal ordering and provenance.

### AL613.13 — Represent scientific disagreement and uncertainty history

**Purpose:** Integrate AL-611 disagreement dossiers and AL-601 uncertainty objects without re-evaluating the science.

**Inputs:** AL-611 discrepancy/heterogeneity handoffs; AL-521 conflict episodes; AL-601 uncertainty; AL-520 synthesis; AL-566 appraisal.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Dissent and uncertainty trajectory segments with native owner statuses and exact versions.

**Failure and recovery:** No majority resolution, averaging, or local contradiction decision is allowed.

**Verification obligation:** All included uncertainty and disagreement records retain owner authority, scope and status.

### AL613.14 — Attach lifecycle transitions without translating away native semantics

**Purpose:** Display claim, certificate, memory, synthesis, contradiction and coordination states as orthogonal owner-native axes.

**Inputs:** AL-612 LCA mapping; AL-435 epistemic states; AL-566 ClaimLifecycle/certificate; AL-538 memory; AL-520 KCP; AL-521 CE; AL-600 case status.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Multi-axis trajectory state annotations pinned to owner revisions and mapping versions.

**Failure and recovery:** No flattened scalar status; unmapped terms remain visible and block cross-axis inference.

**Verification obligation:** Each displayed status is native, versioned and scoped; mapping is descriptive only.

### AL613.15 — Explain scope changes and applicability boundaries

**Purpose:** Track changes in population, domain, conditions, units, environment, time interval and intended use that alter claim applicability.

**Inputs:** Claim revisions; AL-597 semantic interpretation; AL-595 temporal records; AL-566 assessment scope; AL-512 qualification.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Scope-change ledger and applicability intervals linked to claim revisions.

**Failure and recovery:** Narrowing scope is not silently described as universal confirmation; scope expansion requires new evidence.

**Verification obligation:** Every scope change has a before/after definition and canonical owner reference.

### AL613.16 — Represent negative, null, failed and inconclusive outcomes

**Purpose:** Preserve non-confirming outcomes as first-class trajectory events and distinguish them from absence of testing or missing records.

**Inputs:** Experiment/result records; AL-520 Result Records; AL-566 appraisal; AL-521 conflict; AL-601 uncertainty; acquisition completeness.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Negative-evidence timeline with result class, detection limits, power/coverage and missingness state where available.

**Failure and recovery:** Null result is not proof of no effect; failed test is not automatically evidence against the hypothesis; unreported is not negative.

**Verification obligation:** The system preserves exact outcome labels and conditions without converting missingness into zero.

### AL613.17 — Represent revision triggers and downstream impacts

**Purpose:** Link new evidence, correction, contradiction, semantic drift, expiry and policy change to AL-600 coordination cases and affected claim revisions.

**Inputs:** AL-600 case IDs, baseline snapshots, dependency slices, revalidation requests/receipts, AL-435 revisions.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Trigger-to-impact references with bounded dependency semantics and owner decisions.

**Failure and recovery:** AL-613 does not calculate impact closure or revalidation; absent case does not imply no impact.

**Verification obligation:** Every impact segment is a reference to AL-600 or canonical owner evidence, not a local recomputation.

### AL613.18 — Preserve alternative branches and unresolved futures

**Purpose:** Show competing claim revisions, hypotheses and pending owner decisions without selecting one branch for narrative convenience.

**Inputs:** AL-600 competing branches; AL-521 unresolved conflict; AL-562 alternatives; AL-519 hypotheses; owner receipts.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Branch-aware trajectory with active, historical, rejected, pending and unresolved alternatives.

**Failure and recovery:** No branch is pruned merely because another is newer, more frequent or easier to explain.

**Verification obligation:** Every branch has origin, scope, status, dependencies and disposition evidence.

### AL613.19 — Reconstruct a claim trajectory as of a historical cutoff

**Purpose:** Produce a point-in-time trajectory using only events and owner records available under the declared cutoff semantics.

**Inputs:** Pinned owner snapshots, event watermarks, AL-595 temporal relations, AL-600 historical reconstruction receipts, historical AL-612 mappings.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** As-of trajectory projection with completeness and clock uncertainty.

**Failure and recovery:** No present-day status or mapping is back-projected without evidence it applied at the cutoff.

**Verification obligation:** Independent replay with same manifests and projection version yields same result or same declared uncertainty.

### AL613.20 — Compare two trajectory cutoffs

**Purpose:** Explain what changed between two as-of views: new evidence, new interpretation, new policy, new owner decision or corrected history.

**Inputs:** Two query contracts; immutable owner manifests; trajectory projection versions; change provenance.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Differential trajectory report with added, removed-from-view, revised, reclassified and unavailable items.

**Failure and recovery:** An item absent from one snapshot is not declared deleted unless canonical deletion event is present.

**Verification obligation:** Every difference has an event or availability explanation and does not erase prior view.

### AL613.21 — Generate evidence-bounded human-readable explanations

**Purpose:** Convert the typed trajectory into an explanation separating source facts, owner decisions, system classifications, inferred links and unresolved gaps.

**Inputs:** Trajectory graph; explanation templates; evidence links; uncertainty; scope; audience; AL-144 ExplanationClaim where applicable.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Claim trajectory explanation with sentence-level provenance and explicit evidence class.

**Failure and recovery:** No fluent narrative may introduce a causal explanation absent evidence; temporal order is not causality.

**Verification obligation:** Every substantive sentence maps to one or more exact trajectory nodes/edges or is labeled interpretation.

### AL613.22 — Audit explanation completeness and unsupported statements

**Purpose:** Verify that every trajectory claim has evidence, source authority, temporal validity and a bounded scope.

**Inputs:** Generated explanation; source-node/edge references; coverage profile; AL-144 explanation evidence classes; AL-435 assessment.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Explanation audit report with supported, partially supported, unsupported and omitted-critical-context findings.

**Failure and recovery:** Unsupported statements are removed or qualified; omissions remain visible as coverage gaps.

**Verification obligation:** Independent auditor can trace every explanation clause to source records and mapping rules.

### AL613.23 — Handle missing, inaccessible, corrupt and contradictory history

**Purpose:** Represent history gaps precisely and distinguish missing event, inaccessible source, integrity failure, owner denial and inconsistent snapshots.

**Inputs:** Owner retrieval receipts; hashes; watermarks; schema versions; access policy; integrity checks; AL-600 partial completion.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** History integrity and coverage report with recovery requests and explicit uncertainty frontiers.

**Failure and recovery:** No synthetic event is inserted to make timeline continuous; no inaccessible content is guessed.

**Verification obligation:** Failure classification is reproducible and missingness categories remain distinct.

### AL613.24 — Preserve privacy, retention and disclosure boundaries

**Purpose:** Ensure a trajectory does not expose protected content merely because a linked record is discoverable.

**Inputs:** Access decisions; sensitivity labels; AL-538 retention/deletion; source permissions; AL-AC security and data minimization contracts.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Redacted or access-filtered trajectory view with redaction provenance and retained structural placeholders.

**Failure and recovery:** No bypass of owner access control; deletion requests are honored under canonical retention authority; hashes are not assumed harmless.

**Verification obligation:** Authorized and unauthorized views differ only according to policy; every redaction is auditable.

### AL613.25 — Version trajectory projections and enable deterministic replay

**Purpose:** Make a trajectory view reproducible by pinning query, source snapshots, mapping versions, projection code/rules and temporal assumptions.

**Inputs:** Query contract; anchor manifest; projection schema/version; mapping revisions; deterministic ordering rules; hashes.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Immutable projection manifest and replay package referencing owner records.

**Failure and recovery:** No projection is presented as exact if source manifests or projection rules are missing; replay does not execute original external actions.

**Verification obligation:** Same pinned inputs and projection version reproduce identical structural output or identical declared nondeterminism.

### AL613.26 — Publish, update and retire trajectory views without mutating knowledge

**Purpose:** Define consumer-facing lifecycle of the projection itself, including freshness, supersession, access, correction and invalidation notifications.

**Inputs:** Projection manifest; consumer subscriptions; owner correction events; AL-600 coordination receipt; AL-612 mapping changes.

**Operations:**
1. Resolve the canonical subject and bind the request to one Cognitive Identity, Task ID, Working State version and explicit as-of cutoff. Do not infer identity from text similarity.
2. Query only the canonical owner interfaces relevant to this procedure. Preserve owner-native IDs, revisions, schema versions, event types, statuses, scope, time fields, permissions and receipts.
3. Build projection nodes and typed edges from returned references. Record exact relation semantics, direction, evidence class, provenance and owner source. Keep temporal precedence, provenance, derivation, support, correlation and causation separate.
4. Preserve partial order and all uncertainty. Do not fabricate missing timestamps, total order, owner decisions, causal edges or historical states.
5. Apply AL-612 correspondence only for the exact declared use and version; retain native labels and unmapped frontier.
6. Generate a read-only projection segment and a manifest entry with source references, hash, coverage and limitations. Route owner-level corrections to the canonical owner and AL-600 where revision coordination is required.
7. Verify that every display statement can be traced to canonical source nodes/edges or is explicitly labeled as projection classification/inference.

**Output:** Published read-only trajectory view with version, freshness, supersession and correction links.

**Failure and recovery:** Projection publication never promotes/demotes claims, changes memory or authorizes actions.

**Verification obligation:** View retirement preserves prior manifests and routes consequential corrections to canonical owners.

## 9. Maturity and explicit non-claims

L1 documentary architecture and read-only claim-centric projection only. The 26 procedures, 260 invariants, 26 views and 104 validation scenarios are specification artifacts; all scenarios are NOT_STARTED. No runtime event store, graph database, query service, provenance ledger, causal reasoner, belief revision operator, memory manager, source acquisition pipeline, database migration, external replay or canonical owner mutation is implemented or claimed. No GitHub Actions workflow is added or invoked.
