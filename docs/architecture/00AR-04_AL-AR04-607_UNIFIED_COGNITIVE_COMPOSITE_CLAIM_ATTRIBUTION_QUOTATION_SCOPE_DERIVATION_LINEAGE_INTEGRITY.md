# AL-AR04-607 — Unified Cognitive Composite Claim Attribution, Quotation Scope and Derivation Lineage Integrity

**Family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-606; stacked Draft PR #373.  
**Status:** L1 documentary architecture; no runtime attribution auditor or production integration is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model. Internal skills and workers are coordinated operations of the same identity; external people, authors, institutions and models remain external sources/participants.

## 1. Purpose and exact gap

IThink already has canonical provenance owners, episodic source monitoring, conversational provenance continuity, argument source bindings, dialogue move ledgers, artifact interchange and revision coordination. AL-607 does not recreate any of them.

The remaining narrow conformance question is whether a **composite textual assertion** can be traced at the granularity of its actual source-bearing spans and transformation steps. A single sentence may contain a direct quotation, a paraphrase, a translation, a synthesis of several documents, an inference, and generated connective wording. A citation attached to the whole sentence can falsely make every fragment appear to originate in one source. A source may itself quote another source; a later summary may then cite the summary as if it had consulted the primary work. A transformation may silently widen scope, remove a negation or caveat, strengthen modality, change speaker voice, or inherit a citation whose support no longer reaches the final wording.

AL-607 audits this **span-level attribution and derivation boundary**. It verifies whether each output fragment's declared origin, role, transformation path, scope and uncertainty are preserved across AL-603 argument nodes, AL-604 interchange artifacts, AL-605 dialogue moves and existing provenance owners.

**Central rule:** attribution is local to an exact output span and a declared transformation path. A citation attached to a paragraph, sentence, argument or dialogue move does not automatically support every word or proposition inside it.

## 2. Canonical owner boundaries and non-duplication

- **AL-050/074/130** remain canonical provenance, source identity, event trace and lineage owners.
- **AL-057** remains owner of multi-turn inquiry and conversational provenance continuity.
- **AL-320** remains owner of continuous dialogic thinking, thread continuity, source types and dialogue commitments.
- **AL-418/245** remain owners of episodic traces, source monitoring, reconstruction and memory consolidation.
- **AL-387** remains the read-only experience-to-knowledge admission integrity audit.
- **AL-603** owns canonical argument claims, premises, source bindings, warrants, defeaters and argument revisions.
- **AL-604** owns reasoning-artifact interchange and derivation-preserving handoff.
- **AL-605** owns dialogue sessions, participant moves, source requests and procedural state.
- **AL-606** owns revision-to-dialogue reference continuity.
- **AL-435/479/520** own epistemic claim status and evidence appraisal; AL-041 owns scientific validation.
- **AL-600/510** own knowledge revision coordination and world-model evolution.

AL-607 owns only a **read-only, cross-owner attribution conformance audit** for composite textual claims: exact span resolution, transformation-chain completeness, role/scope continuity, quotation/paraphrase/translation fidelity findings, attribution laundering detection and owner-routed correction requests.

AL-607 MUST NOT create a provenance database, citation manager, source repository, argument graph, dialogue ledger, memory store, evidence evaluator, source-authority ranking engine, truth evaluator, legal/licensing decision engine, semantic rewriting engine or new canonical source identity. It MUST NOT rewrite source material, normalize away historical variants, alter argument nodes, mutate dialogue moves, update epistemic statuses, promote knowledge, write memory or authorize actions.

## 3. Normative distinctions

1. Content identity is not source identity.
2. Citation presence is not citation support.
3. Quoted speaker is not quoting author.
4. Paraphrase is not quotation.
5. Translation is not verbatim reproduction.
6. Summary is not primary-source inspection.
7. Synthesis is not a single-source statement.
8. Source existence is not source authority.
9. Textual fidelity is not truth.
10. Missing lineage is not a zero-length lineage.
11. Attribution is span-local.
12. Historical attribution is immutable.

## 4. Audit lifecycle

The audit case uses explicit states: CREATED, OWNERS_RESOLVED, ASSERTION_PINNED, SOURCES_RESOLVED, LINEAGE_TRAVERSAL, SPAN_ALIGNMENT, SCOPE_REVIEW, OWNER_REVIEW_PENDING, MANIFEST_READY, PARTIALLY_TRACEABLE, ATTRIBUTION_TRACEABLE_WITHIN_SCOPE, INCOMPLETE, CONFLICTED, ACCESS_BLOCKED, SUSPENDED, REFUSED and CLOSED. Each transition records exact owner revisions, source/output span references, transformation version, actor/authority, policy version, prior state and receipt. There is no universal VERIFIED or TRUE state.

## 5. Normative data contracts

These are audit projections over owner-native records, not new canonical storage tables:

- **AttributionAuditHeader:** audit_id, derived_assertion_ref, assertion_revision, intended_consumer, requested_scope, policy_version, initiating_task_ref, idempotency_key and state.
- **SpanBinding:** span_ref, artifact_ref, artifact_revision, byte_or_native_locator, language, modality, encoding, digest_if_supplied and access_class.
- **SourceRoleBinding:** span_ref, role (DIRECT_QUOTE, PARAPHRASE, TRANSLATION, TRANSCRIPTION, OCR, SUMMARY, SYNTHESIS, INFERENCE, GENERATED_CONNECTIVE, REPORTED_SPEECH, UNKNOWN), role_owner, review_receipt and scope.
- **DerivationEdge:** input_span_refs[], output_span_ref, transformation_type, actor_or_tool_ref, version, parameters_ref, event_time, owner_receipt and uncertainty.
- **AttributionChain:** output_span_ref, ordered_source_refs[], nested_speaker_refs[], consulted_status, citation_hops[], unresolved_edges[] and chain_status.
- **SpanScopeDelta:** source_scope, output_scope, changed_qualifiers[], polarity_delta, modality_delta, quantifier_delta, temporal_delta, population_delta and reviewer_receipt.
- **AttributionFinding:** finding_id, affected_span_ref, finding_type, severity_basis, source_revision_ref, owner_ref, evidence_refs, uncertainty and required_owner_action.
- **AttributionManifest:** covered_output_spans[], uncovered_spans[], source versions, derivation edges, role bindings, scope deltas, access decisions, owner receipts, unresolved gaps and explicit non-claims.
- **AttributionClosureReceipt:** audit_id, covered_scope, manifest_ref, findings[], owner_request_refs[], unresolved_items[], closure_class and closure_time.

## 6. Thirty-eight detailed procedures

### AL607.01 — Establish bounded attribution audit

**Purpose:** Audit one derived assertion and its known transformation lineage without creating a competing provenance record.

**Inputs:** Derived assertion, target consumer, source manifest, owner revisions, task, policy and idempotency key.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Immutable audit header and scope receipt.

**Failure and recovery:** Unknown owner, mutable alias or conflicting key blocks case creation.

**Verification obligation:** Replay the same request and verify idempotent identity; alter scope and verify conflict.

### AL607.02 — Resolve canonical provenance owners

**Purpose:** Determine which owner controls each source, transformation, dialogue move, argument node and interchange envelope.

**Inputs:** Audit case, owner registry, AL-050/074/130, AL-057/320, AL-603/604/605 references.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Canonical owner responsibility map with read-only permissions.

**Failure and recovery:** Missing owner remains unresolved; no local ownership assumption.

**Verification obligation:** Attempt write through the audit boundary and verify no write-capable operation exists.

### AL607.03 — Pin derived assertion revision

**Purpose:** Bind the audit to exact output text and revision.

**Inputs:** Assertion ID, owner revision, digest if supplied, language, content location and access scope.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Derived assertion pin with exact bytes/reference.

**Failure and recovery:** Unavailable payload or digest is recorded unavailable, never synthesized.

**Verification obligation:** Change one character or encoding and verify pin mismatch.

### AL607.04 — Resolve direct source references

**Purpose:** Enumerate every source explicitly attached to the assertion by its canonical owner.

**Inputs:** Assertion pin, source IDs, owner receipts, access scope.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Direct source manifest.

**Failure and recovery:** Unresolvable citation label remains unresolved, not verified.

**Verification obligation:** Compare manifest to owner export and account for every reference.

### AL607.05 — Resolve transformation lineage

**Purpose:** Enumerate known operations between each source fragment and derived assertion.

**Inputs:** Source manifest, transformation refs, AL-604 envelopes, AL-050/074 records.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Ordered transformation lineage manifest.

**Failure and recovery:** Missing transformation record breaks chain closure.

**Verification obligation:** Remove one lineage edge and verify the gap.

### AL607.06 — Classify source and transformation roles

**Purpose:** Distinguish quotation, paraphrase, translation, transcription, OCR, summary, synthesis, inference and generated text.

**Inputs:** Source fragments, transformation records, artifact annotations, language/modality.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Typed source-role map.

**Failure and recovery:** Ambiguous role remains UNKNOWN.

**Verification obligation:** Test each role and untyped fragment; no inference from fluency.

### AL607.07 — Verify exact quotation spans

**Purpose:** Check whether a direct quotation exactly matches the cited source location.

**Inputs:** Quoted output span, source revision, page/line/byte offsets, encoding and policy.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Quotation-span verification receipt.

**Failure and recovery:** Unavailable source or unexplained normalization yields NOT_VERIFIABLE.

**Verification obligation:** Test exact, truncated, reordered and altered quotations.

### AL607.08 — Verify quotation context and omissions

**Purpose:** Ensure excerpt boundaries do not remove material qualifications or change scope.

**Inputs:** Quote span, adjacent context, omission markers and source version.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Quotation-context assessment.

**Failure and recovery:** Insufficient context prevents CONTEXT_VERIFIED.

**Verification obligation:** Remove a qualifying sentence or negation and verify warning.

### AL607.09 — Verify nested quotation attribution

**Purpose:** Separate current author, quoting author and original attributed speaker.

**Inputs:** Nested quote spans, source documents, attribution markers and citation chain.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Nested attribution chain.

**Failure and recovery:** Unresolved upstream speaker remains UNATTRIBUTED_UPSTREAM.

**Verification obligation:** Test quote-inside-quote with a misattributed original speaker.

### AL607.10 — Verify paraphrase scope

**Purpose:** Determine whether paraphrase preserves polarity, modality, quantification, conditions and exceptions.

**Inputs:** Source span, paraphrased span, language and context.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Paraphrase scope comparison.

**Failure and recovery:** Semantic difference or ambiguous alignment is reported, not rewritten.

**Verification obligation:** Test all/most/some, may/must, correlation/causation and exception deletion.

### AL607.11 — Verify translation lineage

**Purpose:** Preserve original-language source, translated fragment and downstream assertion.

**Inputs:** Original span, translation output, language pair, translator/model version, glossary and review.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Translation lineage receipt.

**Failure and recovery:** Missing original or unresolved ambiguity prevents exact-source attribution.

**Verification obligation:** Test idiom, modal verb, negation and translation drift.

### AL607.12 — Verify transcription and OCR lineage

**Purpose:** Prevent recognized speech or extracted page text from being treated as original digital text.

**Inputs:** Audio/image source, timecode/page-region, transcript/OCR, engine version and review.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Transcription/OCR lineage receipt.

**Failure and recovery:** Uncertain token or missing media region remains unresolved.

**Verification obligation:** Inject recognition substitutions, reading-order errors and speaker attribution errors.

### AL607.13 — Verify summary attribution boundaries

**Purpose:** Determine which summary clauses are supported by which source fragments.

**Inputs:** Summary revision, clause spans, source map, summarizer version and inputs.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Clause-to-source attribution matrix.

**Failure and recovery:** Unmapped clause remains GENERATED_OR_UNSUPPORTED.

**Verification obligation:** Remove one source fragment and verify dependent clauses lose support attribution.

### AL607.14 — Verify multi-source synthesis

**Purpose:** Preserve contributions and disagreement from every source in a composite statement.

**Inputs:** Composite assertion, source fragments and synthesis operation.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Multi-source contribution matrix.

**Failure and recovery:** Aggregate wording cannot conceal material disagreement.

**Verification obligation:** Test three sources where one conflicts and two address different subclaims.

### AL607.15 — Verify citation-chain closure

**Purpose:** Determine whether cited source was actually consulted or merely cited by an intermediary.

**Inputs:** Citation node, consulted document, cited reference and access record.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Citation-chain closure report.

**Failure and recovery:** Unvisited hop remains SECONDARY_CITATION_ONLY.

**Verification obligation:** Test bibliography chain with inaccessible primary work.

### AL607.16 — Verify attribution scope

**Purpose:** Check whether output attributes a narrow result to a broader population, time, domain or claim.

**Inputs:** Source scope, output scope, population, temporal interval and method metadata.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Attribution scope delta.

**Failure and recovery:** Unknown source scope prevents broader attribution.

**Verification obligation:** Test one lab finding generalized to all systems/populations.

### AL607.17 — Verify source-authority boundary

**Purpose:** Distinguish source existence from competence, jurisdiction or authority for the proposition.

**Inputs:** Source identity, issuer, author role, domain, publication type and claim scope.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Source-authority boundary receipt.

**Failure and recovery:** Missing authority metadata remains UNKNOWN; no universal score.

**Verification obligation:** Test official source outside remit and commentary presented as primary authority.

### AL607.18 — Preserve negative and qualifying context

**Purpose:** Detect dropped caveats, null findings, limitations, counterexamples and dissent.

**Inputs:** Source context, limitations, output span and synthesis manifest.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Omission and qualification register.

**Failure and recovery:** Unavailable full source or unreviewed omission remains UNASSESSED.

**Verification obligation:** Remove limitation, null result, minority view and uncertainty.

### AL607.19 — Detect attribution laundering

**Purpose:** Trace unsupported text acquiring apparent source through repeated summaries.

**Inputs:** Ordered summary chain, versions, input/output manifests and citations.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Attribution-laundering findings.

**Failure and recovery:** Missing intermediate version breaks chain closure.

**Verification obligation:** Inject unsupported claim in summary 2 and verify summary 4 cannot cite original source for it.

### AL607.20 — Detect citation drift after revision

**Purpose:** Check whether citation points to changed, superseded or withdrawn source revision.

**Inputs:** Pinned source version, current version, revision receipt and dependent spans.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Citation-drift report.

**Failure and recovery:** Changed source is never silently rebound.

**Verification obligation:** Revise source between extraction and publication.

### AL607.21 — Preserve format-conversion lineage

**Purpose:** Ensure PDF/HTML/OCR/copy extraction retains source identity and locators.

**Inputs:** Original artifact, converted representation, parser/OCR version and native locators.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Format-conversion lineage receipt.

**Failure and recovery:** Unstable mapping remains PARTIAL_LOCATOR.

**Verification obligation:** Test multi-column PDF, HTML reflow, table and scanned page.

### AL607.22 — Preserve attribution in argument decomposition

**Purpose:** Ensure AL-603 claim/premise nodes retain exact source-span bindings.

**Inputs:** AL-603 case/revision, node IDs, source span refs and decomposition receipt.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Argument-node attribution audit.

**Failure and recovery:** No source binding inferred from textual adjacency.

**Verification obligation:** Split paragraph into three claims including an unstated premise.

### AL607.23 — Preserve attribution in dialogue moves

**Purpose:** Distinguish participant assertion from quotation, paraphrase, report or hypothetical.

**Inputs:** AL-605 move, speaker, content spans, source refs and checkpoint.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Dialogue-move attribution receipt.

**Failure and recovery:** Ambiguous voice remains unresolved; no commitment inferred from quoted material.

**Verification obligation:** Test participant quoting an opposing view or third party.

### AL607.24 — Preserve attribution through interchange

**Purpose:** Verify AL-604 transports span and derivation metadata without lossy flattening.

**Inputs:** Source artifact, envelope version, mappings and receiver receipt.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Interchange attribution conformance receipt.

**Failure and recovery:** Unsupported mandatory field blocks COMPLETE.

**Verification obligation:** Round-trip composite quote/paraphrase/translation artifact.

### AL607.25 — Detect unsupported connective text

**Purpose:** Identify claim-bearing connectors introduced by summarizer.

**Inputs:** Derived sentence, token alignment, source fragments and model version.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Generated-connective attribution findings.

**Failure and recovery:** Claim-bearing connector receives no inherited source attribution without support.

**Verification obligation:** Test insertion of therefore, because, despite, all, only and consequently.

### AL607.26 — Preserve transformation uncertainty

**Purpose:** Ensure ambiguity, confidence limits and unreadable spans survive transformations.

**Inputs:** Source uncertainty, transformation metadata and output assertion.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Transformation uncertainty continuity receipt.

**Failure and recovery:** Unknown mapping prevents stronger certainty.

**Verification obligation:** Transform tentative source into categorical summary.

### AL607.27 — Preserve modality, negation and voice

**Purpose:** Check reported speech, possibility, obligation, denial and endorsement remain distinct.

**Inputs:** Source/output spans, speaker role, modality and negation.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Voice and modality continuity receipt.

**Failure and recovery:** Ambiguous voice remains unresolved; no endorsement inferred.

**Verification obligation:** Test alleges, denies, may and must variants.

### AL607.28 — Verify temporal attribution

**Purpose:** Separate valid time, publication time, capture, retrieval and citation time.

**Inputs:** Source temporal metadata, revision and output context.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Temporal attribution record.

**Failure and recovery:** Missing time remains UNKNOWN.

**Verification obligation:** Test historical quote, revised standard and undated capture.

### AL607.29 — Verify speaker and entity identity

**Purpose:** Prevent homonymous authors, pseudonyms, organizations and speakers from being conflated.

**Inputs:** Source metadata, authority IDs, participant refs and disambiguation evidence.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Attribution identity resolution receipt.

**Failure and recovery:** Ambiguous identity remains unresolved.

**Verification obligation:** Test same-name authors, corporate authors and quoted speakers.

### AL607.30 — Handle anonymous and collective sources

**Purpose:** Represent unknown or collective authorship without fabricating a person.

**Inputs:** Source artifact, publisher metadata, author field and acquisition record.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Anonymous/collective attribution record.

**Failure and recovery:** Unavailable author remains UNKNOWN or ANONYMOUS as reported.

**Verification obligation:** Test unsigned reports, group statements and anonymous posts.

### AL607.31 — Preserve access restrictions

**Purpose:** Ensure access loss or license/privacy restrictions do not cause source substitution.

**Inputs:** Source access policy, license/consent, derived artifact and recipient scope.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Restricted-source attribution decision.

**Failure and recovery:** No unauthorized duplication; inaccessible is not nonexistent.

**Verification obligation:** Test revoked access, license expiry, personal data and embargo.

### AL607.32 — Reconcile corrections and retractions

**Purpose:** Propagate authoritative corrections without rewriting prior derived artifacts.

**Inputs:** Source correction receipt, old/new revisions and dependent assertions.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Correction/retraction impact manifest.

**Failure and recovery:** No owner receipt means proposed correction only.

**Verification obligation:** Test retraction after quote publication and correction to table value.

### AL607.33 — Detect circular source laundering

**Purpose:** Detect claims cited by sources that all derive from one unverified origin.

**Inputs:** Citation graph, ancestry and independent-origin receipts.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Source ancestry/circularity findings.

**Failure and recovery:** Unknown ancestry prevents independence claims.

**Verification obligation:** Test five articles citing one inaccessible press release.

### AL607.34 — Handle conflicting source renderings

**Purpose:** Preserve incompatible editions, translations and versions.

**Inputs:** Source edition refs, output citation and discrepancy receipts.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Conflicting source rendering record.

**Failure and recovery:** No canonical edition selection without owner criteria.

**Verification obligation:** Test two editions with changed sentence and competing translations.

### AL607.35 — Produce complete attribution manifest

**Purpose:** Assemble owner-native references and transformation edges for independent reconstruction.

**Inputs:** Audit case, sources, span comparisons, scope checks, owner receipts and access policy.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Read-only manifest with covered/uncovered spans and unresolved gaps.

**Failure and recovery:** Missing mandatory references yields INCOMPLETE.

**Verification obligation:** Independent reviewer reconstructs every output span.

### AL607.36 — Explain attribution limits downstream

**Purpose:** Provide precise consumer-facing claims about supported and unsupported spans.

**Inputs:** Manifest, findings, consumer contract and unresolved issues.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Span-specific attribution boundary receipt.

**Failure and recovery:** No universal VERIFIED/TRUE status.

**Verification obligation:** Verify every status is tied to exact spans and owner evidence.

### AL607.37 — Route corrections to canonical owners

**Purpose:** Request source/argument/dialogue/interchange correction only from its canonical owner.

**Inputs:** Findings, owner map, correction schema and authority context.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Owner-routed correction request and receipt.

**Failure and recovery:** No response remains pending; request is not completion.

**Verification obligation:** Verify each request targets correct owner and cannot mutate another owner.

### AL607.38 — Recover and close attribution audit

**Purpose:** Resume interrupted audit and close only the scope actually inspected.

**Inputs:** Checkpoint, findings, source pins, owner receipts, access log and idempotency keys.

**Operations:**
1. Resolve exact canonical owner references and pin every source/output revision before comparison.
2. Resolve the smallest declared output span and its source span(s); preserve original bytes, native offsets, language, modality and access scope.
3. Traverse only owner-issued derivation references; record operation, actor/tool, version, input/output and declared parameters. Do not invent missing edges or infer origin from wording.
4. Compare the semantic dimensions relevant to this procedure, including speaker, quotation role, polarity, modality, quantification, temporal/population scope, qualifiers and uncertainty.
5. Emit typed findings and exact owner-routed requests. The audit never rewrites the artifact or updates the canonical owner object.
6. Preserve unavailable source payloads, unvisited citation hops, unresolved identities and failed access as explicit gaps in an immutable audit receipt.

**Output:** Recovery record and immutable closure receipt.

**Failure and recovery:** Changed source or corrupt checkpoint forces affected checks to restart.

**Verification obligation:** Interrupt after each request and verify idempotent recovery.

## 7. Downstream contracts

- AL-050/074/130 provide canonical source identities, provenance/event references and transformation receipts; AL-607 reads them and does not create replacement lineage.
- AL-057/320 provide conversational event, speaker, turn and thread references; AL-607 checks attribution boundaries but does not alter conversation state.
- AL-418/245 provide episodic source and reconstruction metadata; a reconstructed memory is never treated as an original source span.
- AL-603 supplies canonical argument nodes and their source bindings; AL-607 returns findings against exact node/span references.
- AL-604 transports supported span and derivation metadata; AL-607 tests conformance and does not define a competing interchange format.
- AL-605 supplies participant move IDs, speaker attribution and source-request receipts; AL-607 distinguishes quoted content from participant commitments.
- AL-435/479/520 and AL-041 receive no epistemic, evidentiary or scientific status change from attribution fidelity findings.
- AL-600/510 receive only explicit correction/impact references where their existing owner contracts require them.

## 8. Maturity and verification boundary

L1 documentary architecture only. The 38 procedures, 380 invariants, 38 read-only projections and 152 validation scenarios are authored design artifacts. All scenarios are NOT_STARTED. No runtime span aligner, source repository, provenance database, quote detector, translation evaluator, semantic rewriting engine, database migration or production integration is implemented or claimed. No GitHub Actions workflow is added or invoked.

## 9. Research limitations

Source-monitoring research distinguishes remembering content from attributing its origin and documents source misattribution risks; it does not provide a deterministic software algorithm for recovering source identity from text. The attribution contract therefore relies on explicit source records and owner-issued derivation metadata, not on model confidence or stylistic cues. W3C PROV supplies generic provenance concepts and constraints, but does not prescribe quotation semantics, citation adequacy or IThink's owner boundaries. These remain explicit IThink contracts.
