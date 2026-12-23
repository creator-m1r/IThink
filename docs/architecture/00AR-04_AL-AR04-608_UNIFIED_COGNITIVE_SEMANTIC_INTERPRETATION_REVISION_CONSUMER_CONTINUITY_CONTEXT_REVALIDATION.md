# AL-AR04-608 — Unified Cognitive Semantic Interpretation Revision, Consumer Continuity and Context-Bound Revalidation

**Identifier:** AL-AR04-608 / AL-608.  
**Parent:** AL-AR04-607 (stacked Draft PR #374).  
**Maturity:** L1 documentary architecture and cross-owner protocol; no new semantic runtime or storage is implemented or claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Purpose and precise gap

AL-597 already owns semantic interpretation: lexical forms and senses, context composition, multilingual mapping, ontology alignment, semantic drift, ambiguity, concept-to-language mapping and semantic revision. AL-600 already coordinates broad knowledge revisions and dependency impact. AL-113/00T-5 owns the shared World Model; 00T-9 owns concept formation and concept lifecycle; 00T-10 owns perceptual grounding; AL-074 owns the unified memory fabric. These owners MUST remain authoritative.

The remaining integration risk is narrower: a semantic interpretation is revised, while multiple downstream artifacts continue to reference the former interpretation. A source may be unchanged while its sense interpretation changes; a concept label may be renamed without changing its extension; a lexical sense may split; two terminology entries may be consolidated; an ontology mapping may be downgraded; a discourse context may resolve a previously ambiguous referent. The affected consumers can include formalization dossiers, arguments, dialogue moves, composite claim attribution, queries, explanations and retrieval views. Each consumer has a different canonical owner and must make its own disposition.

AL-608 defines the **semantic-interpretation-to-consumer continuity boundary**. It pins the old and new semantic interpretation revisions, discovers owner-declared consumers, classifies the exact semantic delta, requests owner-specific revalidation, preserves historical readings, and prevents silent rebinding.

**Central rule:** a semantic interpretation revision does not automatically rewrite any consumer artifact. Every consumer remains bound to the exact interpretation revision it used until its own canonical owner issues an explicit continuation, revalidation, qualification, replacement or withdrawal receipt.

## 2. Non-duplication and owner boundaries

- **AL-597 / 00G / 00R** own semantic interpretation, lexical senses, contextual composition, discourse/reference interpretation, multilingual mapping and semantic revision.
- **00T-9** owns concept creation, abstraction, definition, features, categories, counterexamples, applicability, concept merge/split and lifecycle.
- **00T-10 / AL-596** own perceptual grounding, observations, sensor provenance and grounded claim links.
- **AL-113 / 00T-5** owns the canonical shared World Model and its revisions.
- **AL-074 / 00F** own the single Long-Term Memory Fabric, canonical records, retrieval, provenance and consolidation transactions.
- **AL-600** owns broad revision coordination, dependency impact, revalidation requests, stale-use containment and historical reconstruction.
- **AL-601** owns uncertainty semantics across representations.
- **AL-602** owns verification-result semantics and cross-owner receipts.
- **AL-598 / AL-599** own formalization assurance and formal evidence admission.
- **AL-603** owns argument nodes, premises, warrants and defeaters.
- **AL-604** owns reasoning-artifact interchange and derivation-preserving handoff.
- **AL-605** owns dialogue sessions, participant moves and commitments.
- **AL-606** owns argument-revision/dialogue continuity.
- **AL-607** owns span-level attribution and derivation-lineage audit.

AL-608 owns only the **case-local, read-only coordination protocol** that links a changed AL-597 interpretation to its exact downstream consumers and owner-issued dispositions. It does not become a new lexical interpreter, concept registry, ontology mapper, semantic equivalence engine, entity resolver, dependency graph, memory store, event broker, cache invalidator, revision operator, truth evaluator or action authority.

## 3. Semantic identity and revision distinctions

The protocol MUST preserve the distinction among:
1. sign/token occurrence;
2. normalized lexical form;
3. language-specific lexeme;
4. lexical sense;
5. versioned concept;
6. discourse referent;
7. grounded real-world or model entity;
8. semantic interpretation record;
9. downstream consumer artifact.

The following changes are not interchangeable:
- label/spelling/transliteration change;
- lexical resource edition change;
- lexical sense inventory revision;
- sense split or merge;
- concept definition/extension revision;
- ontology mapping relation change;
- domain or temporal applicability change;
- discourse/context-only reinterpretation;
- referent identity correction;
- grounding revision;
- World Model revision.

The audit MUST NOT infer identity from string equality, ID reuse, embedding similarity, common labels or graph proximity. It MUST NOT infer non-identity from label change alone. Owner-declared semantic relation types remain distinct. SKOS mapping distinctions are informative: `exactMatch`, `closeMatch`, `broadMatch`, `narrowMatch` and `relatedMatch` do not mean the same thing; in particular, `closeMatch` is not transitive, while SKOS defines `exactMatch` as transitive within its own model. AL-608 does not independently assert any such mapping or extend its transitivity to other relation types.

## 4. Case contract and states

A case is bounded by one initiating semantic interpretation revision event, an explicit old/new interpretation pair (or an explicit missing-side state), a consumer scope, a policy version and an idempotency key.

Case states: CREATED, OWNERS_RESOLVED, PRIOR_PINNED, REVISION_PINNED, CONSUMERS_ENUMERATED, IMPACT_ANALYSIS, REVALIDATION_PENDING, PARTIALLY_COMPLETE, OWNER_REVIEW_PENDING, COMPLETE, COMPLETE_WITH_OPEN_ITEMS, INDETERMINATE, BLOCKED, ACCESS_BLOCKED, SUSPENDED, REOPENED and CLOSED.

Per-consumer dispositions: NOT_ASSESSED, UNCHANGED_REFERENCE, RECHECK_CONTEXT, REVALIDATION_REQUIRED, SUPERSEDED_REFERENCE, INVALIDATED_REFERENCE, REPLACED_REFERENCE, OWNER_REVIEW_REQUIRED, UNKNOWN_IMPACT, OWNER_UNAVAILABLE, OWNER_CONFIRMED_CONTINUITY, OWNER_CONFIRMED_QUALIFIED, OWNER_REBOUND, OWNER_WITHDREW and OWNER_DISPUTED.

Notice status is distinct from delivery, receipt, acknowledgement and semantic disposition. A timeout, missing owner, lack of access, silence or failed delivery is never treated as approval or as evidence that the consumer is unaffected.

## 5. Read-only data contracts

These are case-local projections over owner-native records, not new canonical storage tables:

- **SemanticContinuityHeader:** case_id, trigger_ref, initiating_task_ref, prior_interpretation_ref/revision, new_interpretation_ref/revision, requested_consumer_scope, policy_version, idempotency_key, state.
- **SemanticRevisionPin:** owner_ref, interpretation_ref, revision, source_span_refs, lexical_resource_refs, context_ref/version, concept_refs/versions, grounding_refs, world_model_ref/revision, validity interval and owner receipt.
- **ConsumerManifestEntry:** consumer_owner, consumer_ref/revision, dependency_edge_ref/type, interpretation_ref/revision_used, context_ref, temporal scope, access class, discovery receipt and coverage status.
- **SemanticDelta:** trigger_kind, changed_dimensions[], unchanged_dimensions[], unresolved_dimensions[], old/new sense IDs, concept IDs, referent IDs, relation mappings, language/domain/time scopes and owner rationale.
- **ConsumerImpact:** consumer_ref/revision, dependency path, impact dimensions, proposed disposition, required owner action, exact request revision and uncertainty.
- **ContinuityRequest:** request_id, case_id, consumer_owner, consumer_ref/revision, prior interpretation pin, new interpretation pin, requested decision, idempotency key and delivery state.
- **OwnerContinuityReceipt:** owner identity, consumer revision, reviewed old/new semantic pins, disposition, scope, rationale, evidence refs, reviewer/authority, timestamp and signature/reference.
- **SemanticContinuityDossier:** prior/new pins, owner map, consumer manifest, impact graph slice, per-consumer receipts, open frontier, notices, historical bindings, access limits and explicit non-claims.
- **ClosureReceipt:** case_id, covered consumer scope, closure class, unresolved items, late-consumer reopen policy and historical cutoff.

## 6. Thirty-eight detailed procedures

### AL608.01 — Open bounded semantic continuity case

**Purpose:** Create a case for one explicitly identified semantic-interpretation revision and its downstream consumers; do not turn it into a general semantic revision service.

**Inputs:** Change trigger; AL-597 interpretation ID/revision; initiating task; requested consumers; policy and idempotency key.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Case ID, scope receipt, initial state and immutable request fingerprint.

**Failure and recovery:** Missing trigger or mutable interpretation alias blocks case creation; changed payload under same key is a conflict.

**Verification obligation:** Retry identical request and prove one case identity; alter consumer scope and prove conflict.

### AL608.02 — Resolve canonical owner map

**Purpose:** Resolve which subsystem owns each semantic interpretation, concept, grounding, World Model object and dependent artifact.

**Inputs:** AL-597, 00T-9, 00T-10, AL-113, AL-598, AL-603, AL-604, AL-605, AL-607, AL-600 references.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Owner map with read-only authority and required receipt types.

**Failure and recovery:** Unresolved ownership stays OWNER_UNKNOWN; AL-608 does not infer authority from file location.

**Verification obligation:** Attempt to issue a canonical mutation and verify no such operation is exposed.

### AL608.03 — Pin prior semantic interpretation

**Purpose:** Freeze the exact prior interpretation before any comparison or consumer notification.

**Inputs:** Interpretation ID, revision, source spans, chosen sense, alternatives, context snapshot and owner receipt.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Prior interpretation pin with exact version and source-span references.

**Failure and recovery:** Unavailable content or missing revision cannot be reconstructed from current wording.

**Verification obligation:** Change the source span or interpretation revision and verify pin mismatch.

### AL608.04 — Pin lexical and terminology resources

**Purpose:** Record the exact dictionaries, lexicons, terminologies, language models or resource snapshots used by the prior interpretation.

**Inputs:** Resource IDs, editions, language/script, licenses, checksums if supplied and AL-597 receipts.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Resource manifest tied to the prior interpretation.

**Failure and recovery:** Unversioned resource remains RESOURCE_VERSION_UNKNOWN; never assume current edition.

**Verification obligation:** Replace a lexicon edition and verify it is a distinct revision.

### AL608.05 — Pin discourse and task context

**Purpose:** Capture the context that constrained the prior sense selection without copying unrelated conversation or memory.

**Inputs:** Working State version, task scope, discourse references, domain, audience, temporal frame and privacy labels.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Context pin and explicit context-coverage limits.

**Failure and recovery:** Missing context remains CONTEXT_INCOMPLETE; no inferred context completion.

**Verification obligation:** Remove a discourse antecedent and verify the pin no longer matches.

### AL608.06 — Pin concept, grounding and World Model references

**Purpose:** Capture exact owner-native concept and grounding versions referenced by the interpretation.

**Inputs:** 00T-9 concept versions, 00T-10 grounding receipts, AL-113 World Model revision and validity intervals.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Cross-owner reference manifest.

**Failure and recovery:** Missing owner version or grounding receipt remains unresolved; no substitute concept is created.

**Verification obligation:** Revise a concept definition while keeping its label unchanged.

### AL608.07 — Build downstream consumer manifest

**Purpose:** Enumerate known artifacts that consume the exact interpretation revision, using owner-issued dependency references.

**Inputs:** Prior interpretation pin, AL-600 dependency slice, AL-597 dependencies and consumer receipts.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Case-local consumer manifest with direct/indirect paths and coverage limits.

**Failure and recovery:** Unknown dependency edges remain an explicit frontier; absence of a discovered consumer is not proof none exists.

**Verification obligation:** Hide one dependency edge and verify manifest becomes incomplete.

### AL608.08 — Validate semantic identity continuity

**Purpose:** Determine whether old and new interpretation references denote the same lexical sense, concept version, referent or only a related representation.

**Inputs:** Old/new owner receipts, source spans, lexical sense IDs, concept IDs, referent IDs and context scope.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Typed identity-continuity finding.

**Failure and recovery:** Text equality, shared label or embedding similarity cannot establish identity.

**Verification obligation:** Keep same label but change sense/referent and verify identity is not presumed.

### AL608.09 — Classify semantic revision trigger

**Purpose:** Distinguish source correction, lexicon edition, sense inventory, concept definition, context, discourse, grounding, ontology mapping, model, or policy revision.

**Inputs:** Trigger event and owner-native revision metadata.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Typed trigger classification with evidence and uncertainty.

**Failure and recovery:** Ambiguous trigger receives MULTIPLE_POSSIBLE_TRIGGERS.

**Verification obligation:** Test identical text changed by context versus changed by lexicon definition.

### AL608.10 — Compare interpretation dimensions

**Purpose:** Compare sense, referent, concept version, predicate structure, scope, discourse role, language, modality, time and domain separately.

**Inputs:** Pinned old/new interpretations and context/resource versions.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Dimension-wise semantic delta.

**Failure and recovery:** Unavailable dimension remains NOT_COMPARED; no single scalar similarity substitutes.

**Verification obligation:** Change only modality while keeping lexical sense constant.

### AL608.11 — Build bounded dependency slice

**Purpose:** Trace only owner-defined semantic dependency edges needed to assess downstream interpretation continuity.

**Inputs:** Consumer manifest, typed edge semantics, AL-600 case-local dependency references.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Bounded dependency slice and excluded-edge rationale.

**Failure and recovery:** Unknown edge type widens uncertainty frontier and prevents complete closure.

**Verification obligation:** Introduce an untyped edge and verify no unsupported transitive propagation.

### AL608.12 — Classify consumer dependency semantics

**Purpose:** Distinguish meaning-required, context-required, lexical-resource, concept-version, evidence, display-only, historical, and incidental references.

**Inputs:** Dependency edge, consumer contract and owner receipt.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Typed dependency semantics per consumer edge.

**Failure and recovery:** No dependency type inferred solely from co-occurrence or text similarity.

**Verification obligation:** Same interpretation appears in audit note versus formal premise; classify differently.

### AL608.13 — Determine consumer impact disposition

**Purpose:** Assign an owner-review disposition to each affected reference without deciding its semantic content.

**Inputs:** Old/new pins, dependency type, delta dimensions, consumer owner policy.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** UNCHANGED_REFERENCE, RECHECK_CONTEXT, REVALIDATION_REQUIRED, SUPERSEDED_REFERENCE, INVALIDATED_REFERENCE, REPLACED_REFERENCE, UNKNOWN_IMPACT or OWNER_REVIEW_REQUIRED.

**Failure and recovery:** No impact claim without a complete relevant dependency path and owner criteria.

**Verification obligation:** Test each disposition against a distinct synthetic dependency.

### AL608.14 — Preserve historical interpretation

**Purpose:** Keep the old interpretation available for historical reconstruction even when it is no longer suitable for current use.

**Inputs:** Prior pin, revision event, consumer references and historical cutoff.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Immutable historical interpretation link and temporal applicability note.

**Failure and recovery:** No overwrite or retroactive reinterpretation of past outputs.

**Verification obligation:** Query as-of old revision and verify exact former interpretation remains retrievable.

### AL608.15 — Handle label-only changes

**Purpose:** Separate a changed preferred label, spelling, transliteration or abbreviation from a change in lexical sense or concept identity.

**Inputs:** Old/new labels, language/script, sense and concept owner receipts.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Label-change classification and affected display references.

**Failure and recovery:** Label continuity does not imply meaning continuity; label change does not imply concept change.

**Verification obligation:** Rename concept while retaining sense and compare with same label assigned to another sense.

### AL608.16 — Handle sense split

**Purpose:** Represent one prior sense that is now separated into multiple more specific senses without selecting one for every old occurrence.

**Inputs:** Old sense revision, new sense IDs, historical occurrence contexts and AL-597 owner decisions.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** One-to-many successor mapping with occurrence-level unresolved cases.

**Failure and recovery:** No blanket fan-out or arbitrary first-match rebinding.

**Verification obligation:** Split 'bank' into financial institution and river edge; ambiguous old occurrence remains unresolved.

### AL608.17 — Handle sense merge

**Purpose:** Represent multiple prior senses or terminology entries consolidated by a canonical owner while retaining historical distinctions.

**Inputs:** Old sense IDs, new target ID, owner rationale, scope and source history.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Many-to-one successor proposal with preserved old identities.

**Failure and recovery:** Merge receipt does not prove all historical occurrences are equivalent.

**Verification obligation:** Merge overlapping terminology entries but retain a counterexample context.

### AL608.18 — Handle concept-definition revision

**Purpose:** Determine whether a changed definition preserves extension, narrows, broadens, shifts or leaves extension unknown.

**Inputs:** 00T-9 old/new concept versions, essential/typical traits, examples, counterexamples and owner decision.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Definition-impact classification linked to exact concept revisions.

**Failure and recovery:** AL-608 does not run EntityEssenceClassifier as a replacement or decide concept lifecycle.

**Verification obligation:** Change an essential trait while retaining the same concept label.

### AL608.19 — Handle ontology mapping revision

**Purpose:** Preserve mapping relation type, direction, scheme, scope and provenance when a cross-scheme link changes.

**Inputs:** AL-597 mapping receipts, scheme IDs, relation type and version, owner decision.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Mapping-revision delta and affected consumer list.

**Failure and recovery:** No conversion of closeMatch/relatedMatch/broadMatch into exact identity; no transitivity assumptions beyond the declared relation semantics.

**Verification obligation:** Replace closeMatch with narrower mapping and test transitive consumer assumptions.

### AL608.20 — Handle multilingual mapping revision

**Purpose:** Identify affected language-specific forms and translation mappings while preserving concept identity separately from translation wording.

**Inputs:** Language pair, lexical forms, senses, translation resource version and reviewer receipt.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Language-specific impact map.

**Failure and recovery:** Translation alignment does not create concept identity or guarantee full equivalence.

**Verification obligation:** Revise one translation while preserving the original-language concept.

### AL608.21 — Handle context-only reinterpretation

**Purpose:** Re-evaluate an occurrence when discourse, domain, audience, task or time context changes but the lexical resource is unchanged.

**Inputs:** Occurrence, old/new Working State and discourse versions, candidate readings.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Occurrence-scoped recheck request.

**Failure and recovery:** A context change does not globally revise the lexical sense inventory.

**Verification obligation:** Switch 'cell' from biology to spreadsheet context in a single occurrence.

### AL608.22 — Handle referent change or ambiguity

**Purpose:** Distinguish a changed real-world referent from a changed lexical sense and from unresolved reference.

**Inputs:** Occurrence, discourse referent, entity references, temporal validity and 00T-10 grounding receipts.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Referent continuity or unresolved-reference finding.

**Failure and recovery:** Same name or description cannot prove same real-world entity.

**Verification obligation:** Two people share a name; later context identifies one only.

### AL608.23 — Handle temporal and domain scope changes

**Purpose:** Determine whether an interpretation remains valid across historical periods, jurisdiction, discipline or technical domain.

**Inputs:** Old/new scope, valid-time intervals, domain constraints and owner receipts.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Temporal/domain applicability delta.

**Failure and recovery:** A present-day definition is not retroactively imposed on historical use.

**Verification obligation:** Test a term whose meaning changed across engineering standards revisions.

### AL608.24 — Revalidate argument consumers

**Purpose:** Route exact AL-603 argument nodes, premises, warrants and defeaters that reference the changed semantic interpretation to their owner.

**Inputs:** Consumer manifest, AL-603 node IDs/revisions and semantic delta.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Version-pinned argument revalidation request and receipt references.

**Failure and recovery:** AL-608 does not edit arguments, infer premise truth or move defeaters.

**Verification obligation:** Change a premise's sense and verify dependent warrant requests revalidation.

### AL608.25 — Revalidate formalization consumers

**Purpose:** Identify AL-598 formalization symbols and assumptions that were derived from the changed interpretation.

**Inputs:** Formalization dossier, symbol mapping, source spans and AL-598 owner receipt.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Formalization impact request tied to exact dossier revision.

**Failure and recovery:** No automatic theorem invalidation or proof re-execution by AL-608.

**Verification obligation:** Change a quantifier sense and verify exact formalization consumer is flagged.

### AL608.26 — Revalidate dialogue consumers

**Purpose:** Identify AL-605 moves and commitments whose intended meaning depends on the changed interpretation, preserving the historical session reading.

**Inputs:** Move IDs, speaker attribution, interpretation pin and AL-605 checkpoint.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Dialogue continuity request with old reading and proposed recheck scope.

**Failure and recovery:** No retroactive change to what a participant historically said or meant without owner review.

**Verification obligation:** A participant used an ambiguous technical term; new glossary definition appears later.

### AL608.27 — Revalidate composite attribution consumers

**Purpose:** Identify AL-607 span findings whose source attribution is unchanged but semantic interpretation of a cited span has changed.

**Inputs:** AL-607 manifest, exact spans, source revisions and semantic revision receipt.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Attribution/meaning cross-reference request.

**Failure and recovery:** A source citation remaining valid does not imply its interpretation remains unchanged.

**Verification obligation:** Keep source bytes identical while correcting the interpreted sense.

### AL608.28 — Revalidate query and explanation consumers

**Purpose:** Find cached semantic queries, generated definitions, explanations and retrieval keys tied to the old interpretation.

**Inputs:** Query IDs, explanation revisions, retrieval snapshots and owner dependency receipts.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Consumer re-render/requery request with historical output preserved.

**Failure and recovery:** No silent replacement of an old answer in historical logs.

**Verification obligation:** Change concept preferred label and test current UI versus archived explanation.

### AL608.29 — Contain stale retrieval and caches

**Purpose:** Request scoped stale-use containment for caches and derived views that might expose old interpretations as current.

**Inputs:** Consumer impact dispositions, cache/index versions and AL-600 containment contract.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Containment request and downstream acknowledgement ledger.

**Failure and recovery:** No direct cache invalidation or memory mutation by AL-608.

**Verification obligation:** A stale cache remains visible after owner has revised the interpretation.

### AL608.30 — Notify canonical consumers

**Purpose:** Issue idempotent, version-pinned notices to owners of affected consumer artifacts.

**Inputs:** Consumer manifest, impact class, old/new pins, owner endpoints and access policy.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Notice receipts with delivery status distinct from acknowledgement and decision.

**Failure and recovery:** Delivery, receipt, acknowledgement and revalidation are separate states.

**Verification obligation:** Simulate duplicate delivery and lost acknowledgement.

### AL608.31 — Process owner revalidation receipts

**Purpose:** Validate that each response is from the canonical owner and addresses exact requested revisions and scope.

**Inputs:** Request IDs, owner identity, receipt signature/reference, consumer revision and decision.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Accepted, partial, stale, rejected or quarantined receipt.

**Failure and recovery:** Silence is not approval; malformed or stale receipt cannot close a dependency.

**Verification obligation:** Return a receipt for the wrong consumer revision.

### AL608.32 — Handle unavailable consumers and partial completion

**Purpose:** Keep case open or bounded-partial when one consumer is unavailable or access-restricted.

**Inputs:** Pending request ledger, retries, access denials and known dependency frontier.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Partial completion report with unresolved consumer IDs.

**Failure and recovery:** Unavailable is not unaffected; no fabricated acknowledgement.

**Verification obligation:** One downstream owner times out while other owners complete.

### AL608.33 — Preserve divergent interpretation branches

**Purpose:** Keep competing context-specific interpretations separate where both remain legitimate under different domains or time scopes.

**Inputs:** Old interpretation, branch context, owner decisions and dependency manifests.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Branch-preserving continuity map.

**Failure and recovery:** No forced global winner or majority vote.

**Verification obligation:** Same term validly maps to distinct meanings in two engineering disciplines.

### AL608.34 — Coordinate concurrent semantic revisions

**Purpose:** Resolve races between concept revision, lexical resource update and context re-evaluation using owner versions and concurrency tokens.

**Inputs:** Concurrent revision IDs, owner snapshots, event ordering and If-Match/ETag where available.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Ordered or explicitly concurrent revision relation and retry plan.

**Failure and recovery:** Wall-clock order alone cannot establish semantic causality.

**Verification obligation:** Apply two concurrent revisions to one interpretation and test stale-write rejection.

### AL608.35 — Discover late-arriving consumers

**Purpose:** Extend a case when a new consumer reference is found after initial impact closure.

**Inputs:** New owner receipt, previous manifest version and case closure state.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** New manifest version and reopened/restricted case receipt.

**Failure and recovery:** Late discovery never rewrites prior closure; reopen lineage is explicit.

**Verification obligation:** Add an archived formal dossier after initial closure.

### AL608.36 — Recover interrupted continuity processing

**Purpose:** Resume after a failure without duplicate notices, lost receipts or changed pins.

**Inputs:** Checkpoint, idempotency keys, source pins, pending requests and owner receipts.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Recovery receipt with exact resumed step and replay outcome.

**Failure and recovery:** Changed baseline or corrupt checkpoint forces affected checks to restart.

**Verification obligation:** Interrupt after notice send but before acknowledgement persistence.

### AL608.37 — Prevent automatic semantic rebinding

**Purpose:** Ensure downstream artifacts cannot silently adopt a new sense, concept or ontology mapping merely because IDs or labels match.

**Inputs:** Old/new mapping, consumer owner policy and proposed continuation references.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Explicit rebind request requiring consumer-owner disposition.

**Failure and recovery:** No global automatic replacement, silent alias migration or inference of endorsement.

**Verification obligation:** Keep ID constant but revise concept extension and observe blocked silent rebind.

### AL608.38 — Produce continuity explanation

**Purpose:** Explain which consumers remain valid, require recheck, are superseded or remain unresolved, with exact evidence paths.

**Inputs:** Case history, old/new pins, owner receipts, impact manifest and policy.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Consumer-by-consumer continuity dossier and explicit non-claims.

**Failure and recovery:** No global SEMANTICS_VALID verdict; unreviewed consumers remain listed.

**Verification obligation:** Independent reviewer reconstructs why each consumer was classified.

### AL608.39 — Close or reopen continuity case

**Purpose:** Close only the requested bounded scope after required owners respond or explicit unresolved items are accepted as open limitations.

**Inputs:** Continuity dossier, owner receipts, unresolved frontier, closure policy and cutoff.

**Operations:**
1. Resolve the canonical owner for every referenced semantic interpretation and consumer artifact; bind the operation to one Cognitive Identity, Task ID and Working State version.
2. Pin immutable old/new interpretation revisions and all relevant source, resource, context, concept, grounding and World Model references. Keep missing references explicit.
3. Enumerate only owner-issued dependency edges. Classify each edge by the consumer's declared semantic dependency, not by string similarity, embedding proximity or co-occurrence.
4. Compare the dimensions named by this procedure. Preserve unchanged, changed and unresolved dimensions separately; do not compress them into one similarity score.
5. Produce case-local impact dispositions and version-pinned owner requests. Do not write to canonical owners, rewrite historical artifacts or silently rebind consumer references.
6. Validate every owner receipt against the requested consumer revision, old/new semantic pins, scope and authority. Keep delivery, acknowledgement, review and decision as separate states.
7. Record the exact output, limitations, unresolved frontier and recovery point so another reviewer can reconstruct the decision.

**Output:** Closure receipt or reopened case linked to prior closure.

**Failure and recovery:** Closure is not proof all repository consumers were found; late consumers reopen scope.

**Verification obligation:** Close with one inaccessible consumer and verify COMPLETE_WITH_OPEN_ITEMS, not COMPLETE.

## 7. Cross-owner protocol sequence

1. AL-597 publishes an owner-authenticated semantic interpretation revision event with exact prior/new revision references and change dimensions.
2. AL-608 pins the event and resolves canonical owners; missing owners or revisions block complete analysis.
3. AL-608 obtains a case-local dependency slice from AL-600 and owner-native consumer manifests. Unknown dependency edges remain an open frontier.
4. AL-608 compares semantic identity dimensions without deciding the canonical semantic meaning.
5. AL-608 sends each consumer owner a request tied to the exact consumer revision and exact old/new interpretation revisions.
6. Consumer owners decide whether to retain the old binding, recheck context, qualify, rebind, supersede, invalidate, withdraw or dispute their artifact.
7. AL-600 coordinates broad stale-use containment and historical reconstruction where required. AL-602 receipt semantics govern assurance receipt interpretation.
8. AL-608 produces a bounded continuity dossier. AL-074 remains the only logical Long-Term Memory; AL-113 remains the only canonical World Model.

## 8. Mapping semantics and propagation constraints

- A lexical label is not a concept identity.
- A lexical sense is not a grounded referent.
- A concept mapping is not an entity identity assertion.
- `closeMatch` is not transitive under SKOS; AL-608 MUST NOT propagate it transitively.
- `exactMatch` transitivity is accepted only when the mapping owner explicitly uses the SKOS semantics and the relevant scheme/version constraints are satisfied; AL-608 does not infer new exact matches.
- Broader/narrower mappings preserve direction. A broad concept cannot silently replace a narrower concept in a premise, formal symbol or dialogue commitment.
- Relatedness is not substitutability.
- A label-only change does not necessarily require semantic revalidation; a sense/concept/context change may require it even when the visible label is identical.
- A sense split requires occurrence-specific review. A sense merge does not erase historical sense IDs.
- Context-only reinterpretation is occurrence-scoped and does not globally revise a lexical resource.
- An ontology or lexicon correction does not rewrite what an earlier speaker or author historically asserted.

## 9. Maturity and explicit non-claims

L1 documentary architecture and interface contract only. The 38 procedures, 380 invariants, 38 read-only projections and 152 scenarios are specification artifacts. All scenarios are NOT_STARTED. No new semantic resolver, ontology store, lexical resource manager, global dependency graph, memory schema, cache invalidator, event broker, semantic runtime, migration, production integration or empirical test execution is implemented or claimed. No GitHub Actions workflow is added or invoked.
